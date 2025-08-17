<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Services\PaymentService;
use App\Services\StripeService;
use App\Models\SystemSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SubscriptionController extends Controller
{
    protected $paymentService;
    protected $stripeService;

    public function __construct(PaymentService $paymentService, StripeService $stripeService)
    {
        $this->paymentService = $paymentService;
        $this->stripeService = $stripeService;
    }

    /**
     * Display subscription information
     */
    public function index()
    {
        $user = Auth::user();
        $subscription = $user->subscription;
        
        // Get subscription pricing from settings
        $monthlyPrice = SystemSetting::get('subscription.vendor_monthly_price', 999.00);
        $trialDays = SystemSetting::get('subscription.trial_days', 14);

        $subscriptionData = null;
        if ($subscription) {
            try {
                $stripeSubscription = $this->stripeService->getSubscription($subscription->stripe_subscription_id);
                $subscriptionData = [
                    'local' => $subscription,
                    'stripe' => $stripeSubscription,
                ];
            } catch (\Exception $e) {
                // Handle case where Stripe subscription doesn't exist
                $subscriptionData = [
                    'local' => $subscription,
                    'stripe' => null,
                ];
            }
        }

        return view('vendor.subscription.index', compact(
            'subscriptionData',
            'monthlyPrice',
            'trialDays'
        ));
    }

    /**
     * Show subscription creation form
     */
    public function create()
    {
        $user = Auth::user();
        
        // Check if already subscribed
        $subscription = $user->subscription;
        if ($subscription && $subscription->isActive()) {
            return redirect()->route('vendor.subscription.index')
                ->with('info', 'You already have an active subscription.');
        }

        $monthlyPrice = SystemSetting::get('subscription.vendor_monthly_price', 999.00);
        $trialDays = SystemSetting::get('subscription.trial_days', 14);

        return view('vendor.subscription.create', compact('monthlyPrice', 'trialDays'));
    }

    /**
     * Create subscription
     */
    public function store(Request $request)
    {
        try {
            $user = Auth::user();
            
            if (!$user->isVendor()) {
                return redirect()->back()->with('error', 'Only vendors can subscribe.');
            }

            $result = $this->paymentService->subscribeVendor($user);

            return response()->json([
                'success' => true,
                'subscription_id' => $result['subscription']->id,
                'client_secret' => $result['client_secret'],
                'redirect_url' => route('vendor.subscription.index'),
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ], 400);
        }
    }

    /**
     * Cancel subscription
     */
    public function cancel(Request $request)
    {
        $request->validate([
            'immediately' => 'boolean',
            'reason' => 'nullable|string|max:500',
        ]);

        try {
            $user = Auth::user();
            $immediately = $request->boolean('immediately', false);

            $this->paymentService->cancelVendorSubscription($user, $immediately);

            $message = $immediately 
                ? 'Your subscription has been canceled immediately.' 
                : 'Your subscription will be canceled at the end of the current billing period.';

            return redirect()->route('vendor.subscription.index')
                ->with('success', $message);

        } catch (\Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    /**
     * Reactivate subscription
     */
    public function reactivate(Request $request)
    {
        try {
            $user = Auth::user();
            $subscription = $user->subscription;

            if (!$subscription) {
                return redirect()->route('vendor.subscription.create')
                    ->with('info', 'Please create a new subscription.');
            }

            // Update Stripe subscription to not cancel at period end
            $stripeSubscription = $this->stripeService->updateSubscription(
                $subscription->stripe_subscription_id,
                ['cancel_at_period_end' => false]
            );

            // Update local subscription
            $subscription->update([
                'status' => $stripeSubscription->status,
                'canceled_at' => null,
            ]);

            return redirect()->route('vendor.subscription.index')
                ->with('success', 'Your subscription has been reactivated.');

        } catch (\Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    /**
     * Update payment method
     */
    public function updatePaymentMethod(Request $request)
    {
        $request->validate([
            'payment_method' => 'required|string',
        ]);

        try {
            $user = Auth::user();
            $subscription = $user->subscription;

            if (!$subscription) {
                return response()->json(['error' => 'No subscription found.'], 404);
            }

            $customer = $this->stripeService->getCustomer($subscription->stripe_customer_id);

            // Attach payment method to customer
            $paymentMethod = \Stripe\PaymentMethod::retrieve($request->payment_method);
            $paymentMethod->attach(['customer' => $customer->id]);

            // Set as default payment method
            $this->stripeService->updateSubscription(
                $subscription->stripe_subscription_id,
                ['default_payment_method' => $request->payment_method]
            );

            return response()->json([
                'success' => true,
                'message' => 'Payment method updated successfully.'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ], 400);
        }
    }

    /**
     * Download invoice
     */
    public function downloadInvoice(Request $request, string $invoiceId)
    {
        try {
            $user = Auth::user();
            $subscription = $user->subscription;

            if (!$subscription) {
                abort(404, 'Subscription not found.');
            }

            // Get invoice from Stripe
            $invoice = \Stripe\Invoice::retrieve($invoiceId);

            // Verify invoice belongs to this customer
            if ($invoice->customer !== $subscription->stripe_customer_id) {
                abort(403, 'Unauthorized access to invoice.');
            }

            // Redirect to Stripe's hosted invoice page
            return redirect($invoice->hosted_invoice_url);

        } catch (\Exception $e) {
            abort(404, 'Invoice not found.');
        }
    }

    /**
     * Get subscription status for AJAX calls
     */
    public function status()
    {
        $user = Auth::user();
        $subscription = $user->subscription;

        if (!$subscription) {
            return response()->json(['status' => 'none']);
        }

        try {
            $stripeSubscription = $this->stripeService->getSubscription($subscription->stripe_subscription_id);
            
            return response()->json([
                'status' => $stripeSubscription->status,
                'current_period_end' => $stripeSubscription->current_period_end,
                'cancel_at_period_end' => $stripeSubscription->cancel_at_period_end,
                'trial_end' => $stripeSubscription->trial_end,
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Unable to fetch subscription status.'
            ], 500);
        }
    }
}
