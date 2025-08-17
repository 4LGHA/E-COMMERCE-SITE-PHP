<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Stripe\Stripe;
use App\Services\PaymentService;
use App\Services\StripeService;

class PaymentServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        // Bind StripeService first so it can be injected into PaymentService
        $this->app->singleton(StripeService::class, function ($app) {
            return new StripeService();
        });

        $this->app->singleton(PaymentService::class, function ($app) {
            return new PaymentService($app->make(StripeService::class));
        });
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        // Set Stripe API key
        Stripe::setApiKey(config('services.stripe.secret'));
    }
}
