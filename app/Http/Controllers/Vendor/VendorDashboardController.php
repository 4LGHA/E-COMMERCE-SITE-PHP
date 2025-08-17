<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Order;
use App\Models\VendorEarning;
use App\Models\VendorSubscription;
use App\Models\Dispute;
use App\Models\Payout;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class VendorDashboardController extends Controller
{
    /**
     * Display the vendor dashboard.
     */
    public function index()
    {
        $user = Auth::user();
        $vendor = $user->vendor;

        if (!$vendor) {
            return redirect()->route('dashboard')->with('error', 'Vendor profile not found.');
        }

        // Dashboard statistics
        $stats = [
            'total_products' => $user->products()->count(),
            'approved_products' => $user->products()->approved()->count(),
            'pending_products' => $user->products()->pending()->count(),
            'rejected_products' => $user->products()->where('status', 'rejected')->count(),
            'total_orders' => $this->getVendorOrders()->count(),
            'pending_orders' => $this->getVendorOrders()->where('orders.status', 'pending')->count(),
            'total_earnings' => $user->earnings()->sum('net_amount'),
            'pending_earnings' => $user->earnings()->pending()->sum('net_amount'),
            'paid_earnings' => $user->earnings()->paidOut()->sum('net_amount'),
            'open_disputes' => $user->vendor->disputes()->open()->count(),
        ];

        // Recent products
        $recentProducts = $user->products()
            ->with('category')
            ->latest()
            ->take(5)
            ->get();

        // Recent orders
        $recentOrders = $this->getVendorOrders()
            ->with(['customer', 'orderItems.product'])
            ->latest('orders.created_at')
            ->take(5)
            ->get();

        // Earnings chart data (last 30 days)
        $earningsData = $user->earnings()
            ->where('earned_at', '>=', now()->subDays(30))
            ->selectRaw('DATE(earned_at) as date, SUM(net_amount) as earnings')
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        // Subscription status
        $subscription = $user->subscription;

        return view('vendor.dashboard', compact(
            'stats',
            'recentProducts',
            'recentOrders',
            'earningsData',
            'subscription',
            'vendor'
        ));
    }

    /**
     * Display vendor earnings.
     */
    public function earnings(Request $request)
    {
        $user = Auth::user();

        $query = $user->earnings()->with(['order', 'product', 'payout']);

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by date range
        if ($request->filled('date_from')) {
            $query->whereDate('earned_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('earned_at', '<=', $request->date_to);
        }

        $earnings = $query->latest('earned_at')->paginate(20);

        // Summary statistics
        $summary = [
            'total_earnings' => $user->earnings()->sum('net_amount'),
            'pending_earnings' => $user->earnings()->pending()->sum('net_amount'),
            'paid_earnings' => $user->earnings()->paidOut()->sum('net_amount'),
            'this_month_earnings' => $user->earnings()
                ->whereMonth('earned_at', now()->month)
                ->whereYear('earned_at', now()->year)
                ->sum('net_amount'),
        ];

        return view('vendor.earnings.index', compact('earnings', 'summary'));
    }

    /**
     * Display vendor payouts.
     */
    public function payouts()
    {
        $user = Auth::user();
        $vendor = $user->vendor;

        $payouts = Payout::where('vendor_id', $vendor->id)
            ->with('earnings')
            ->latest()
            ->paginate(20);

        // Summary statistics
        $summary = [
            'total_payouts' => $payouts->sum('amount'),
            'pending_payouts' => Payout::where('vendor_id', $vendor->id)->pending()->sum('amount'),
            'completed_payouts' => Payout::where('vendor_id', $vendor->id)->completed()->sum('amount'),
            'last_payout' => Payout::where('vendor_id', $vendor->id)->completed()->latest('completed_at')->first(),
        ];

        return view('vendor.payouts.index', compact('payouts', 'summary'));
    }

    /**
     * Display vendor subscription.
     */
    public function subscription()
    {
        $user = Auth::user();
        $subscription = $user->subscription;

        return view('vendor.subscription.index', compact('subscription'));
    }

    /**
     * Display vendor disputes.
     */
    public function disputes()
    {
        $user = Auth::user();
        $vendor = $user->vendor;

        $disputes = $vendor->disputes()
            ->with(['order', 'earning', 'assignedTo'])
            ->latest()
            ->paginate(20);

        return view('vendor.disputes.index', compact('disputes'));
    }

    /**
     * Create a new dispute.
     */
    public function createDispute(Request $request)
    {
        $request->validate([
            'type' => 'required|in:payout,commission,order,product,other',
            'subject' => 'required|string|max:255',
            'description' => 'required|string|max:2000',
            'order_id' => 'nullable|exists:orders,id',
            'earning_id' => 'nullable|exists:vendor_earnings,id',
            'disputed_amount' => 'nullable|numeric|min:0',
            'attachments' => 'nullable|array|max:5',
            'attachments.*' => 'file|mimes:jpg,jpeg,png,pdf,doc,docx|max:5120',
        ]);

        $user = Auth::user();
        $vendor = $user->vendor;

        $data = $request->only(['type', 'subject', 'description', 'order_id', 'earning_id', 'disputed_amount']);
        $data['vendor_id'] = $vendor->id;

        // Handle file uploads
        if ($request->hasFile('attachments')) {
            $attachments = [];
            foreach ($request->file('attachments') as $file) {
                $path = $file->store('disputes', 'public');
                $attachments[] = Storage::url($path);
            }
            $data['attachments'] = $attachments;
        }

        $dispute = Dispute::create($data);

        // TODO: Send notification to admins
        // event(new DisputeCreated($dispute));

        return redirect()->route('vendor.disputes.index')
            ->with('success', 'Dispute created successfully. Our team will review it shortly.');
    }

    /**
     * Get vendor orders query.
     */
    private function getVendorOrders()
    {
        $user = Auth::user();

        return Order::join('order_items', 'orders.id', '=', 'order_items.order_id')
            ->where('order_items.vendor_id', $user->vendor->id)
            ->select('orders.*')
            ->distinct();
    }
}
