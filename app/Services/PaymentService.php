<?php

namespace App\Services;

use App\Models\User;
use App\Models\Order;
use App\Models\VendorSubscription;
use App\Models\VendorEarning;
use App\Models\Payout;
use App\Models\SystemSetting;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PaymentService
{
    protected $stripeService;

    public function __construct(StripeService $stripeService)
    {
        $this->stripeService = $stripeService;
    }

    /**
     * Subscribe a vendor to the platform
     */
    public function subscribeVendor(User $user): array
    {
        if (!$user->isVendor()) {
            throw new \Exception('Only vendors can subscribe to the platform.');
        }

        $vendor = $user->vendor;
        if (!$vendor) {
            throw new \Exception('Vendor profile not found.');
        }

        // Check if already subscribed
        $existingSubscription = $user->subscription;
        if ($existingSubscription && $existingSubscription->isActive()) {
            throw new \Exception('Vendor is already subscribed.');
        }

        // Get subscription price from settings
        $monthlyPrice = SystemSetting::get('subscription.vendor_monthly_price', 999.00);
        $trialDays = SystemSetting::get('subscription.trial_days', 14);

        // Create Stripe price if not exists (you might want to cache this)
        $priceId = $this->getOrCreateSubscriptionPrice($monthlyPrice);

        // Create subscription with trial
        $subscription = $this->stripeService->createSubscription($user, $priceId, [
            'trial_period_days' => $trialDays,
        ]);

        // Save subscription to database
        VendorSubscription::updateOrCreate(
            ['user_id' => $user->id],
            [
                'vendor_id' => $vendor->id,
                'stripe_subscription_id' => $subscription->id,
                'stripe_customer_id' => $subscription->customer,
                'plan_name' => 'Vendor Monthly',
                'plan_price' => $monthlyPrice,
                'status' => $subscription->status,
                'current_period_start' => \Carbon\Carbon::createFromTimestamp($subscription->current_period_start),
                'current_period_end' => \Carbon\Carbon::createFromTimestamp($subscription->current_period_end),
                'trial_ends_at' => $subscription->trial_end ? \Carbon\Carbon::createFromTimestamp($subscription->trial_end) : null,
            ]
        );

        return [
            'subscription' => $subscription,
            'client_secret' => $subscription->latest_invoice->payment_intent->client_secret ?? null,
        ];
    }

    /**
     * Cancel vendor subscription
     */
    public function cancelVendorSubscription(User $user, bool $immediately = false): void
    {
        $subscription = $user->subscription;
        if (!$subscription) {
            throw new \Exception('No active subscription found.');
        }

        // Cancel in Stripe
        $stripeSubscription = $this->stripeService->cancelSubscription(
            $subscription->stripe_subscription_id,
            $immediately
        );

        // Update local subscription
        $subscription->update([
            'status' => $stripeSubscription->status,
            'canceled_at' => $immediately ? now() : \Carbon\Carbon::createFromTimestamp($stripeSubscription->current_period_end),
        ]);
    }

    /**
     * Process order payment
     */
    public function processOrderPayment(Order $order, array $paymentData): array
    {
        $paymentIntent = $this->stripeService->createPaymentIntent(
            $order->total_amount,
            $order->currency,
            [
                'metadata' => [
                    'order_id' => $order->id,
                    'order_number' => $order->order_number,
                ],
                'description' => "Payment for order #{$order->order_number}",
            ]
        );

        // Update order with payment intent
        $order->update([
            'stripe_payment_intent_id' => $paymentIntent->id,
            'payment_status' => 'pending',
        ]);

        return [
            'payment_intent' => $paymentIntent,
            'client_secret' => $paymentIntent->client_secret,
        ];
    }

    /**
     * Calculate and create vendor earnings from an order
     */
    public function calculateVendorEarnings(Order $order): void
    {
        if ($order->payment_status !== 'paid') {
            return;
        }

        DB::transaction(function () use ($order) {
            foreach ($order->orderItems as $item) {
                $vendor = $item->vendor;
                $product = $item->product;

                // Get commission rate (vendor-specific > category-specific > global)
                $commissionRate = $this->getCommissionRate($vendor, $product->category);

                $grossAmount = $item->total_price;
                $commissionAmount = $grossAmount * $commissionRate;
                $netAmount = $grossAmount - $commissionAmount;

                VendorEarning::create([
                    'user_id' => $vendor->user_id,
                    'vendor_id' => $vendor->id,
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'gross_amount' => $grossAmount,
                    'commission_rate' => $commissionRate,
                    'commission_amount' => $commissionAmount,
                    'net_amount' => $netAmount,
                    'status' => 'pending',
                    'earned_at' => now(),
                ]);
            }
        });
    }

    /**
     * Process vendor payouts
     */
    public function processVendorPayouts(array $vendorIds = null): array
    {
        $minimumPayout = SystemSetting::get('commission.minimum_payout', 1000.00);
        $results = [];

        $query = VendorEarning::pending()
            ->selectRaw('vendor_id, SUM(net_amount) as total_earnings')
            ->groupBy('vendor_id')
            ->having('total_earnings', '>=', $minimumPayout);

        if ($vendorIds) {
            $query->whereIn('vendor_id', $vendorIds);
        }

        $vendorEarnings = $query->get();

        foreach ($vendorEarnings as $earning) {
            try {
                $result = $this->createVendorPayout($earning->vendor_id, $earning->total_earnings);
                $results[] = $result;
            } catch (\Exception $e) {
                Log::error('Failed to create payout for vendor', [
                    'vendor_id' => $earning->vendor_id,
                    'amount' => $earning->total_earnings,
                    'error' => $e->getMessage()
                ]);
                $results[] = [
                    'vendor_id' => $earning->vendor_id,
                    'success' => false,
                    'error' => $e->getMessage()
                ];
            }
        }

        return $results;
    }

    /**
     * Create a payout for a vendor
     */
    protected function createVendorPayout(int $vendorId, float $amount): array
    {
        return DB::transaction(function () use ($vendorId, $amount) {
            $vendor = \App\Models\Vendor::findOrFail($vendorId);

            // Create payout record
            $payout = Payout::create([
                'vendor_id' => $vendorId,
                'amount' => $amount,
                'currency' => 'PHP',
                'status' => 'pending',
                'processed_by' => auth()->id(),
            ]);

            // Mark earnings as paid out
            $earnings = VendorEarning::where('vendor_id', $vendorId)
                ->where('status', 'pending')
                ->get();

            foreach ($earnings as $earning) {
                $earning->update([
                    'status' => 'paid_out',
                    'payout_id' => $payout->id,
                ]);
            }

            return [
                'vendor_id' => $vendorId,
                'payout_id' => $payout->id,
                'amount' => $amount,
                'success' => true
            ];
        });
    }

    /**
     * Get commission rate for vendor/category
     */
    protected function getCommissionRate($vendor, $category): float
    {
        // Check for vendor-specific rate
        $vendorRate = \App\Models\CommissionSetting::forVendor($vendor->id)
            ->currentlyEffective()
            ->first();

        if ($vendorRate) {
            return $vendorRate->commission_rate;
        }

        // Check for category-specific rate
        $categoryRate = \App\Models\CommissionSetting::forCategory($category->id)
            ->currentlyEffective()
            ->first();

        if ($categoryRate) {
            return $categoryRate->commission_rate;
        }

        // Use global rate
        $globalRate = \App\Models\CommissionSetting::global()
            ->currentlyEffective()
            ->first();

        return $globalRate ? $globalRate->commission_rate : 0.05; // 5% default
    }

    /**
     * Get or create subscription price in Stripe
     */
    protected function getOrCreateSubscriptionPrice(float $amount): string
    {
        // In a real application, you might want to cache this or store it in settings
        $cacheKey = "stripe_price_vendor_monthly_{$amount}";
        
        // For now, we'll create a new price each time
        // In production, you should reuse existing prices
        $product = $this->stripeService->createProduct('Vendor Monthly Subscription', [
            'description' => 'Monthly subscription for vendors on the platform',
        ]);

        $price = $this->stripeService->createPrice($product->id, $amount, 'php', [
            'recurring' => [
                'interval' => 'month',
            ],
        ]);

        return $price->id;
    }
}
