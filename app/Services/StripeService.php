<?php

namespace App\Services;

use Stripe\Stripe;
use Stripe\Customer;
use Stripe\Subscription;
use Stripe\PaymentIntent;
use Stripe\Transfer;
use Stripe\Account;
use Stripe\Price;
use Stripe\Product;
use Stripe\Webhook;
use Stripe\Exception\SignatureVerificationException;
use App\Models\User;
use App\Models\VendorSubscription;
use Illuminate\Support\Facades\Log;

class StripeService
{
    public function __construct()
    {
        Stripe::setApiKey(config('services.stripe.secret'));
    }

    /**
     * Create or retrieve a Stripe customer
     */
    public function createOrGetCustomer(User $user): Customer
    {
        // Check if user already has a Stripe customer ID
        if ($user->stripe_customer_id) {
            try {
                return Customer::retrieve($user->stripe_customer_id);
            } catch (\Exception $e) {
                Log::warning('Failed to retrieve existing Stripe customer', [
                    'user_id' => $user->id,
                    'stripe_customer_id' => $user->stripe_customer_id,
                    'error' => $e->getMessage()
                ]);
            }
        }

        // Create new customer
        $customer = Customer::create([
            'email' => $user->email,
            'name' => $user->name,
            'phone' => $user->phone,
            'metadata' => [
                'user_id' => $user->id,
                'role' => $user->role,
            ],
        ]);

        // Save customer ID to user
        $user->update(['stripe_customer_id' => $customer->id]);

        return $customer;
    }

    /**
     * Create a subscription for a vendor
     */
    public function createSubscription(User $user, string $priceId, array $options = []): Subscription
    {
        $customer = $this->createOrGetCustomer($user);

        $subscriptionData = array_merge([
            'customer' => $customer->id,
            'items' => [
                ['price' => $priceId],
            ],
            'payment_behavior' => 'default_incomplete',
            'payment_settings' => [
                'save_default_payment_method' => 'on_subscription',
            ],
            'expand' => ['latest_invoice.payment_intent'],
            'metadata' => [
                'user_id' => $user->id,
                'vendor_id' => $user->vendor->id ?? null,
            ],
        ], $options);

        return Subscription::create($subscriptionData);
    }

    /**
     * Cancel a subscription
     */
    public function cancelSubscription(string $subscriptionId, bool $immediately = false): Subscription
    {
        if ($immediately) {
            return Subscription::retrieve($subscriptionId)->cancel();
        }

        return Subscription::update($subscriptionId, [
            'cancel_at_period_end' => true,
        ]);
    }

    /**
     * Create a payment intent
     */
    public function createPaymentIntent(float $amount, string $currency = 'php', array $options = []): PaymentIntent
    {
        $paymentIntentData = array_merge([
            'amount' => $amount * 100, // Convert to cents
            'currency' => strtolower($currency),
            'automatic_payment_methods' => [
                'enabled' => true,
            ],
        ], $options);

        return PaymentIntent::create($paymentIntentData);
    }

    /**
     * Create a transfer to vendor
     */
    public function createTransfer(float $amount, string $destinationAccount, array $options = []): Transfer
    {
        $transferData = array_merge([
            'amount' => $amount * 100, // Convert to cents
            'currency' => 'php',
            'destination' => $destinationAccount,
        ], $options);

        return Transfer::create($transferData);
    }

    /**
     * Create a connected account for vendor
     */
    public function createConnectedAccount(User $user): Account
    {
        return Account::create([
            'type' => 'express',
            'country' => 'PH',
            'email' => $user->email,
            'capabilities' => [
                'card_payments' => ['requested' => true],
                'transfers' => ['requested' => true],
            ],
            'business_type' => 'individual',
            'metadata' => [
                'user_id' => $user->id,
                'vendor_id' => $user->vendor->id ?? null,
            ],
        ]);
    }

    /**
     * Create account link for onboarding
     */
    public function createAccountLink(string $accountId, string $returnUrl, string $refreshUrl): \Stripe\AccountLink
    {
        return \Stripe\AccountLink::create([
            'account' => $accountId,
            'refresh_url' => $refreshUrl,
            'return_url' => $returnUrl,
            'type' => 'account_onboarding',
        ]);
    }

    /**
     * Verify webhook signature
     */
    public function verifyWebhookSignature(string $payload, string $signature): \Stripe\Event
    {
        $webhookSecret = config('services.stripe.webhook.secret');
        
        return Webhook::constructEvent(
            $payload,
            $signature,
            $webhookSecret
        );
    }

    /**
     * Get subscription by ID
     */
    public function getSubscription(string $subscriptionId): Subscription
    {
        return Subscription::retrieve($subscriptionId);
    }

    /**
     * Update subscription
     */
    public function updateSubscription(string $subscriptionId, array $data): Subscription
    {
        return Subscription::update($subscriptionId, $data);
    }

    /**
     * Get customer by ID
     */
    public function getCustomer(string $customerId): Customer
    {
        return Customer::retrieve($customerId);
    }

    /**
     * Create a product in Stripe
     */
    public function createProduct(string $name, array $options = []): Product
    {
        return Product::create(array_merge([
            'name' => $name,
        ], $options));
    }

    /**
     * Create a price for a product
     */
    public function createPrice(string $productId, float $amount, string $currency = 'php', array $options = []): Price
    {
        return Price::create(array_merge([
            'product' => $productId,
            'unit_amount' => $amount * 100, // Convert to cents
            'currency' => strtolower($currency),
        ], $options));
    }

    /**
     * Get account by ID
     */
    public function getAccount(string $accountId): Account
    {
        return Account::retrieve($accountId);
    }

    /**
     * Get payment intent by ID
     */
    public function getPaymentIntent(string $paymentIntentId): PaymentIntent
    {
        return PaymentIntent::retrieve($paymentIntentId);
    }
}
