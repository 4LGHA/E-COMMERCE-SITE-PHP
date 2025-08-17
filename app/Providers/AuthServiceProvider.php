<?php

namespace App\Providers;

// use Illuminate\Support\Facades\Gate;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;
use App\Models\User;
use App\Models\Product;
use App\Models\Order;
use App\Models\VendorEarning;
use App\Policies\ProductPolicy;
use App\Policies\OrderPolicy;
use App\Policies\VendorEarningPolicy;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The model to policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        Product::class => ProductPolicy::class,
        Order::class => OrderPolicy::class,
        VendorEarning::class => VendorEarningPolicy::class,
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        $this->registerPolicies();

        // Admin Gates
        Gate::define('admin-access', function (User $user) {
            return $user->isAdmin();
        });

        Gate::define('manage-users', function (User $user) {
            return $user->isAdmin();
        });

        Gate::define('manage-products', function (User $user) {
            return $user->isAdmin();
        });

        Gate::define('manage-commissions', function (User $user) {
            return $user->isAdmin();
        });

        // Vendor Gates
        Gate::define('vendor-access', function (User $user) {
            return $user->isVendor();
        });

        Gate::define('manage-own-products', function (User $user) {
            return $user->isVendor();
        });

        Gate::define('view-earnings', function (User $user) {
            return $user->isVendor();
        });

        // Logistics Gates
        Gate::define('logistics-access', function (User $user) {
            return $user->isLogistics();
        });

        Gate::define('manage-deliveries', function (User $user) {
            return $user->isLogistics();
        });

        // Finance Gates
        Gate::define('finance-access', function (User $user) {
            return $user->isFinance();
        });

        Gate::define('process-payouts', function (User $user) {
            return $user->isFinance();
        });

        Gate::define('view-financial-reports', function (User $user) {
            return $user->isFinance() || $user->isAdmin();
        });
    }
}
