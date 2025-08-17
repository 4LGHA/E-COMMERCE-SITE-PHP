<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Product;
use App\Models\Order;
use App\Models\Vendor;
use App\Models\VendorEarning;
use App\Models\Dispute;
use App\Models\CommissionSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminDashboardController extends Controller
{
    /**
     * Display the admin dashboard.
     */
    public function index()
    {
        // Dashboard statistics
        $stats = [
            'total_users' => User::count(),
            'active_vendors' => Vendor::approved()->count(),
            'pending_vendors' => Vendor::pending()->count(),
            'total_products' => Product::count(),
            'pending_products' => Product::pending()->count(),
            'approved_products' => Product::approved()->count(),
            'total_orders' => Order::count(),
            'pending_orders' => Order::where('status', 'pending')->count(),
            'total_revenue' => Order::where('status', 'delivered')->sum('total_amount'),
            'pending_disputes' => Dispute::open()->count(),
            'high_priority_disputes' => Dispute::highPriority()->count(),
        ];

        // Recent activities
        $recentProducts = Product::pending()
            ->with(['user', 'category'])
            ->latest('submitted_at')
            ->take(5)
            ->get();

        $recentOrders = Order::with(['customer', 'logisticsPartner'])
            ->latest()
            ->take(5)
            ->get();

        $recentDisputes = Dispute::with(['vendor.user'])
            ->latest()
            ->take(5)
            ->get();

        // Revenue chart data (last 30 days)
        $revenueData = Order::where('status', 'delivered')
            ->where('created_at', '>=', now()->subDays(30))
            ->selectRaw('DATE(created_at) as date, SUM(total_amount) as revenue')
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        return view('admin.dashboard', compact(
            'stats',
            'recentProducts',
            'recentOrders',
            'recentDisputes',
            'revenueData'
        ));
    }

    /**
     * Display pending products for approval.
     */
    public function pendingProducts()
    {
        $products = Product::pending()
            ->with(['user', 'vendor', 'category'])
            ->latest('submitted_at')
            ->paginate(20);

        return view('admin.products.pending', compact('products'));
    }

    /**
     * Approve a product.
     */
    public function approveProduct(Product $product)
    {
        $this->authorize('approve', $product);

        if ($product->status !== 'pending_approval') {
            return redirect()->back()->with('error', 'Only pending products can be approved.');
        }

        $product->update([
            'status' => 'approved',
            'approved_at' => now(),
            'rejected_at' => null,
            'rejection_reason' => null,
        ]);

        // Send notification to vendor
        $product->user->notify(new \App\Notifications\ProductApprovedNotification($product));

        // Broadcast event
        event(new \App\Events\ProductApproved($product));

        return redirect()->back()->with('success', 'Product approved successfully.');
    }

    /**
     * Reject a product.
     */
    public function rejectProduct(Request $request, Product $product)
    {
        $this->authorize('reject', $product);

        $request->validate([
            'rejection_reason' => 'required|string|max:1000',
        ]);

        if ($product->status !== 'pending_approval') {
            return redirect()->back()->with('error', 'Only pending products can be rejected.');
        }

        $product->update([
            'status' => 'rejected',
            'rejected_at' => now(),
            'rejection_reason' => $request->rejection_reason,
            'approved_at' => null,
        ]);

        // Send notification to vendor
        $product->user->notify(new \App\Notifications\ProductRejectedNotification($product));

        // Broadcast event
        event(new \App\Events\ProductRejected($product));

        return redirect()->back()->with('success', 'Product rejected successfully.');
    }

    /**
     * Display all products.
     */
    public function products(Request $request)
    {
        $query = Product::with(['user', 'vendor', 'category']);

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by category
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        // Search by name or SKU
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('sku', 'like', "%{$search}%");
            });
        }

        $products = $query->latest()->paginate(20);

        return view('admin.products.index', compact('products'));
    }

    /**
     * Display all users.
     */
    public function users(Request $request)
    {
        $query = User::query();

        // Filter by role
        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status === 'active');
        }

        // Search by name or email
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $users = $query->latest()->paginate(20);

        return view('admin.users.index', compact('users'));
    }

    /**
     * Show user details.
     */
    public function showUser(User $user)
    {
        $user->load(['vendor', 'logisticsPartner', 'financeTeamMember']);

        $stats = [];

        if ($user->isVendor()) {
            $stats = [
                'total_products' => $user->products()->count(),
                'approved_products' => $user->products()->approved()->count(),
                'total_earnings' => $user->earnings()->sum('net_amount'),
                'pending_earnings' => $user->earnings()->pending()->sum('net_amount'),
            ];
        } elseif ($user->isLogistics()) {
            $stats = [
                'assigned_orders' => $user->assignedOrders()->count(),
                'completed_deliveries' => $user->assignedOrders()->where('status', 'delivered')->count(),
            ];
        }

        return view('admin.users.show', compact('user', 'stats'));
    }

    /**
     * Update user status.
     */
    public function updateUserStatus(Request $request, User $user)
    {
        $request->validate([
            'status' => 'required|boolean',
        ]);

        $user->update(['status' => $request->status]);

        $statusText = $request->status ? 'activated' : 'deactivated';
        
        return redirect()->back()->with('success', "User {$statusText} successfully.");
    }

    /**
     * Display commission settings.
     */
    public function commissions()
    {
        $globalSetting = CommissionSetting::global()->currentlyEffective()->first();
        $categorySettings = CommissionSetting::forCategory(null)->currentlyEffective()
            ->with('category')
            ->get();
        $vendorSettings = CommissionSetting::forVendor(null)->currentlyEffective()
            ->with('vendor.user')
            ->get();

        return view('admin.commissions.index', compact(
            'globalSetting',
            'categorySettings',
            'vendorSettings'
        ));
    }

    /**
     * Update commission rates.
     */
    public function updateCommissionRates(Request $request)
    {
        $request->validate([
            'global_rate' => 'required|numeric|min:0|max:1',
            'category_rates' => 'nullable|array',
            'category_rates.*' => 'numeric|min:0|max:1',
            'vendor_rates' => 'nullable|array',
            'vendor_rates.*' => 'numeric|min:0|max:1',
        ]);

        DB::transaction(function () use ($request) {
            // Update global rate
            CommissionSetting::updateOrCreate(
                ['type' => 'global', 'category_id' => null, 'vendor_id' => null],
                [
                    'commission_rate' => $request->global_rate,
                    'is_active' => true,
                    'effective_from' => now(),
                    'created_by' => auth()->id(),
                ]
            );

            // Update category rates
            if ($request->filled('category_rates')) {
                foreach ($request->category_rates as $categoryId => $rate) {
                    CommissionSetting::updateOrCreate(
                        ['type' => 'category', 'category_id' => $categoryId, 'vendor_id' => null],
                        [
                            'commission_rate' => $rate,
                            'is_active' => true,
                            'effective_from' => now(),
                            'created_by' => auth()->id(),
                        ]
                    );
                }
            }

            // Update vendor rates
            if ($request->filled('vendor_rates')) {
                foreach ($request->vendor_rates as $vendorId => $rate) {
                    CommissionSetting::updateOrCreate(
                        ['type' => 'vendor', 'category_id' => null, 'vendor_id' => $vendorId],
                        [
                            'commission_rate' => $rate,
                            'is_active' => true,
                            'effective_from' => now(),
                            'created_by' => auth()->id(),
                        ]
                    );
                }
            }
        });

        return redirect()->back()->with('success', 'Commission rates updated successfully.');
    }
}
