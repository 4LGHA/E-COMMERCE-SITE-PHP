<?php

namespace App\Http\Controllers;

use App\Services\PaymentService;
use App\Services\StripeService;
use App\Models\Order;
use App\Models\VendorSubscription;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Stripe\Exception\SignatureVerificationException;

class PaymentController extends Controller
{
    protected $paymentService;
    protected $stripeService;

    public function __construct(PaymentService $paymentService, StripeService $stripeService)
    {
        $this->paymentService = $paymentService;
        $this->stripeService = $stripeService;
    }

    /**
     * Subscribe vendor to the platform
     */
    public function subscribe(Request $request)
    {
        try {
            $user = Auth::user();
            
            if (!$user->isVendor()) {
                return response()->json(['error' => 'Only vendors can subscribe.'], 403);
            }

            $result = $this->paymentService->subscribeVendor($user);

            return response()->json([
                'success' => true,
                'subscription_id' => $result['subscription']->id,
                'client_secret' => $result['client_secret'],
                'message' => 'Subscription created successfully. Complete payment to activate.',
            ]);

        } catch (\Exception $e) {
            Log::error('Subscription creation failed', [
                'user_id' => Auth::id(),
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'error' => $e->getMessage()
            ], 400);
        }
    }

    /**
     * Cancel vendor subscription
     */
    public function cancelSubscription(Request $request)
    {
        $request->validate([
            'immediately' => 'boolean',
        ]);

        try {
            $user = Auth::user();
            $immediately = $request->boolean('immediately', false);

            $this->paymentService->cancelVendorSubscription($user, $immediately);

            $message = $immediately 
                ? 'Subscription canceled immediately.' 
                : 'Subscription will be canceled at the end of the current billing period.';

            return response()->json([
                'success' => true,
                'message' => $message,
            ]);

        } catch (\Exception $e) {
            Log::error('Subscription cancellation failed', [
                'user_id' => Auth::id(),
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'error' => $e->getMessage()
            ], 400);
        }
    }

    /**
     * Create payment intent for order
     */
    public function createOrderPayment(Request $request, Order $order)
    {
        $request->validate([
            'payment_method' => 'required|string',
        ]);

        try {
            // Check if user can pay for this order
            if ($order->customer_id && $order->customer_id !== Auth::id()) {
                return response()->json(['error' => 'Unauthorized'], 403);
            }

            $result = $this->paymentService->processOrderPayment($order, $request->all());

            return response()->json([
                'success' => true,
                'payment_intent_id' => $result['payment_intent']->id,
                'client_secret' => $result['client_secret'],
            ]);

        } catch (\Exception $e) {
            Log::error('Order payment creation failed', [
                'order_id' => $order->id,
                'user_id' => Auth::id(),
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'error' => 'Failed to create payment. Please try again.'
            ], 400);
        }
    }

    /**
     * Handle Stripe webhooks
     */
    public function handleStripeWebhook(Request $request)
    {
        $payload = $request->getContent();
        $signature = $request->header('Stripe-Signature');

        try {
            $event = $this->stripeService->verifyWebhookSignature($payload, $signature);
        } catch (SignatureVerificationException $e) {
            Log::error('Invalid webhook signature', ['error' => $e->getMessage()]);
            return response('Invalid signature', 400);
        }

        try {
            $this->handleWebhookEvent($event);
            return response('Webhook handled', 200);
        } catch (\Exception $e) {
            Log::error('Webhook handling failed', [
                'event_type' => $event->type,
                'event_id' => $event->id,
                'error' => $e->getMessage()
            ]);
            return response('Webhook handling failed', 500);
        }
    }

    /**
     * Handle specific webhook events
     */
    protected function handleWebhookEvent($event)
    {
        switch ($event->type) {
            case 'customer.subscription.created':
            case 'customer.subscription.updated':
                $this->handleSubscriptionUpdated($event->data->object);
                break;

            case 'customer.subscription.deleted':
                $this->handleSubscriptionDeleted($event->data->object);
                break;

            case 'invoice.payment_succeeded':
                $this->handleInvoicePaymentSucceeded($event->data->object);
                break;

            case 'invoice.payment_failed':
                $this->handleInvoicePaymentFailed($event->data->object);
                break;

            case 'payment_intent.succeeded':
                $this->handlePaymentIntentSucceeded($event->data->object);
                break;

            case 'payment_intent.payment_failed':
                $this->handlePaymentIntentFailed($event->data->object);
                break;

            default:
                Log::info('Unhandled webhook event', ['type' => $event->type]);
        }
    }

    /**
     * Handle subscription updated webhook
     */
    protected function handleSubscriptionUpdated($subscription)
    {
        $vendorSubscription = VendorSubscription::where('stripe_subscription_id', $subscription->id)->first();
        
        if ($vendorSubscription) {
            $vendorSubscription->update([
                'status' => $subscription->status,
                'current_period_start' => \Carbon\Carbon::createFromTimestamp($subscription->current_period_start),
                'current_period_end' => \Carbon\Carbon::createFromTimestamp($subscription->current_period_end),
                'canceled_at' => $subscription->canceled_at ? \Carbon\Carbon::createFromTimestamp($subscription->canceled_at) : null,
            ]);

            Log::info('Subscription updated', [
                'subscription_id' => $subscription->id,
                'status' => $subscription->status
            ]);
        }
    }

    /**
     * Handle subscription deleted webhook
     */
    protected function handleSubscriptionDeleted($subscription)
    {
        $vendorSubscription = VendorSubscription::where('stripe_subscription_id', $subscription->id)->first();
        
        if ($vendorSubscription) {
            $vendorSubscription->update([
                'status' => 'canceled',
                'canceled_at' => now(),
            ]);

            Log::info('Subscription deleted', ['subscription_id' => $subscription->id]);
        }
    }

    /**
     * Handle invoice payment succeeded webhook
     */
    protected function handleInvoicePaymentSucceeded($invoice)
    {
        if ($invoice->subscription) {
            $vendorSubscription = VendorSubscription::where('stripe_subscription_id', $invoice->subscription)->first();
            
            if ($vendorSubscription) {
                $vendorSubscription->update(['status' => 'active']);
                
                Log::info('Invoice payment succeeded', [
                    'subscription_id' => $invoice->subscription,
                    'amount' => $invoice->amount_paid / 100
                ]);
            }
        }
    }

    /**
     * Handle invoice payment failed webhook
     */
    protected function handleInvoicePaymentFailed($invoice)
    {
        if ($invoice->subscription) {
            $vendorSubscription = VendorSubscription::where('stripe_subscription_id', $invoice->subscription)->first();
            
            if ($vendorSubscription) {
                $vendorSubscription->update(['status' => 'past_due']);
                
                Log::warning('Invoice payment failed', [
                    'subscription_id' => $invoice->subscription,
                    'amount' => $invoice->amount_due / 100
                ]);

                // TODO: Send notification to vendor about failed payment
            }
        }
    }

    /**
     * Handle payment intent succeeded webhook
     */
    protected function handlePaymentIntentSucceeded($paymentIntent)
    {
        $order = Order::where('stripe_payment_intent_id', $paymentIntent->id)->first();
        
        if ($order) {
            $order->update([
                'payment_status' => 'paid',
                'status' => 'confirmed',
            ]);

            // Calculate vendor earnings
            $this->paymentService->calculateVendorEarnings($order);

            Log::info('Order payment succeeded', [
                'order_id' => $order->id,
                'amount' => $paymentIntent->amount / 100
            ]);

            // TODO: Send order confirmation notifications
        }
    }

    /**
     * Handle payment intent failed webhook
     */
    protected function handlePaymentIntentFailed($paymentIntent)
    {
        $order = Order::where('stripe_payment_intent_id', $paymentIntent->id)->first();
        
        if ($order) {
            $order->update(['payment_status' => 'failed']);

            Log::warning('Order payment failed', [
                'order_id' => $order->id,
                'amount' => $paymentIntent->amount / 100
            ]);

            // TODO: Send payment failure notification
        }
    }
}
