<?php

namespace App\Http\Controllers\Logistics;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\DeliveryTracking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LogisticsDashboardController extends Controller
{
    /**
     * Display the logistics dashboard.
     */
    public function index()
    {
        $user = Auth::user();
        $logisticsPartner = $user->logisticsPartner;

        if (!$logisticsPartner) {
            return redirect()->route('dashboard')->with('error', 'Logistics partner profile not found.');
        }

        // Dashboard statistics
        $stats = [
            'assigned_orders' => $logisticsPartner->assignedOrders()->count(),
            'pending_orders' => $logisticsPartner->assignedOrders()->where('status', 'pending')->count(),
            'in_transit_orders' => $logisticsPartner->assignedOrders()->where('status', 'in_transit')->count(),
            'delivered_orders' => $logisticsPartner->assignedOrders()->where('status', 'delivered')->count(),
        ];

        // Recent orders
        $recentOrders = $logisticsPartner->assignedOrders()
            ->with(['customer', 'orderItems.product'])
            ->latest()
            ->take(5)
            ->get();

        return view('logistics.dashboard', compact(
            'stats',
            'recentOrders',
            'logisticsPartner'
        ));
    }

    /**
     * Display all orders assigned to the logistics partner.
     */
    public function orders()
    {
        $user = Auth::user();
        $logisticsPartner = $user->logisticsPartner;

        $orders = $logisticsPartner->assignedOrders()
            ->with(['customer', 'orderItems.product'])
            ->latest()
            ->paginate(20);

        return view('logistics.orders.index', compact('orders'));
    }

    /**
     * Display a specific order.
     */
    public function showOrder(Order $order)
    {
        $user = Auth::user();
        $logisticsPartner = $user->logisticsPartner;

        // Check if order is assigned to this logistics partner
        if ($order->logistics_partner_id !== $logisticsPartner->id) {
            return redirect()->route('logistics.orders.index')
                ->with('error', 'You are not authorized to view this order.');
        }

        $order->load(['customer', 'orderItems.product', 'deliveryTracking']);

        return view('logistics.orders.show', compact('order'));
    }

    /**
     * Update order status.
     */
    public function updateOrderStatus(Request $request, Order $order)
    {
        $user = Auth::user();
        $logisticsPartner = $user->logisticsPartner;

        // Check if order is assigned to this logistics partner
        if ($order->logistics_partner_id !== $logisticsPartner->id) {
            return redirect()->route('logistics.orders.index')
                ->with('error', 'You are not authorized to update this order.');
        }

        $request->validate([
            'status' => 'required|in:pending,processing,in_transit,delivered,failed_delivery',
            'notes' => 'nullable|string|max:500',
        ]);

        $order->update([
            'status' => $request->status,
            'last_updated_by' => $user->id,
        ]);

        // Create delivery tracking entry
        DeliveryTracking::create([
            'order_id' => $order->id,
            'logistics_partner_id' => $logisticsPartner->id,
            'status' => $request->status,
            'description' => $request->notes,
            'location' => $request->location ?? null,
            'tracked_at' => now(),
        ]);

        // Notify customer about status update
        $order->customer->notify(new \App\Notifications\OrderStatusUpdatedNotification($order));

        return redirect()->route('logistics.orders.show', $order)
            ->with('success', 'Order status updated successfully.');
    }

    /**
     * Confirm delivery of an order.
     */
    public function confirmDelivery(Request $request, Order $order)
    {
        $user = Auth::user();
        $logisticsPartner = $user->logisticsPartner;

        // Check if order is assigned to this logistics partner
        if ($order->logistics_partner_id !== $logisticsPartner->id) {
            return redirect()->route('logistics.orders.index')
                ->with('error', 'You are not authorized to update this order.');
        }

        $request->validate([
            'delivery_notes' => 'nullable|string|max:500',
            'recipient_name' => 'required|string|max:100',
        ]);

        $order->update([
            'status' => 'delivered',
            'delivered_at' => now(),
            'recipient_name' => $request->recipient_name,
            'delivery_notes' => $request->delivery_notes,
            'last_updated_by' => $user->id,
        ]);

        // Create delivery tracking entry
        DeliveryTracking::create([
            'order_id' => $order->id,
            'logistics_partner_id' => $logisticsPartner->id,
            'status' => 'delivered',
            'description' => 'Order delivered to ' . $request->recipient_name,
            'location' => $request->location ?? null,
            'tracked_at' => now(),
        ]);

        // Notify customer about delivery
        $order->customer->notify(new \App\Notifications\OrderDeliveredNotification($order));

        return redirect()->route('logistics.orders.index')
            ->with('success', 'Delivery confirmed successfully.');
    }

    /**
     * Display delivery tracking management.
     */
    public function tracking()
    {
        $user = Auth::user();
        $logisticsPartner = $user->logisticsPartner;

        $trackingEntries = DeliveryTracking::where('logistics_partner_id', $logisticsPartner->id)
            ->with('order')
            ->latest('tracked_at')
            ->paginate(20);

        return view('logistics.tracking.index', compact('trackingEntries'));
    }

    /**
     * Update tracking information for an order.
     */
    public function updateTracking(Request $request, Order $order)
    {
        $user = Auth::user();
        $logisticsPartner = $user->logisticsPartner;

        // Check if order is assigned to this logistics partner
        if ($order->logistics_partner_id !== $logisticsPartner->id) {
            return redirect()->route('logistics.tracking.index')
                ->with('error', 'You are not authorized to update tracking for this order.');
        }

        $request->validate([
            'status' => 'required|in:pending,processing,in_transit,delivered,failed_delivery',
            'notes' => 'required|string|max:500',
            'location' => 'nullable|string|max:255',
        ]);

        // Create delivery tracking entry
        DeliveryTracking::create([
            'order_id' => $order->id,
            'logistics_partner_id' => $logisticsPartner->id,
            'status' => $request->status,
            'description' => $request->notes,
            'location' => $request->location,
            'tracked_at' => now(),
        ]);

        // Update order status if needed
        if ($order->status !== $request->status) {
            $order->update([
                'status' => $request->status,
                'last_updated_by' => $user->id,
            ]);

            // Notify customer about status update
            $order->customer->notify(new \App\Notifications\OrderStatusUpdatedNotification($order));
        }

        return redirect()->route('logistics.tracking.index')
            ->with('success', 'Tracking information updated successfully.');
    }
}