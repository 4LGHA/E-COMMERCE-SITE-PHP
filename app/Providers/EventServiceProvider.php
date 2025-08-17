<?php

namespace App\Providers;

use Illuminate\Auth\Events\Registered;
use Illuminate\Auth\Listeners\SendEmailVerificationNotification;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Event;
use App\Events\ProductApproved;
use App\Events\ProductRejected;
use App\Events\OrderStatusUpdated;
use App\Events\PayoutProcessed;
use App\Events\DisputeCreated;
use App\Listeners\SendProductApprovalNotification;
use App\Listeners\SendProductRejectionNotification;
use App\Listeners\SendOrderStatusNotification;
use App\Listeners\SendPayoutNotification;
use App\Listeners\SendDisputeNotification;

class EventServiceProvider extends ServiceProvider
{
    /**
     * The event to listener mappings for the application.
     *
     * @var array<class-string, array<int, class-string>>
     */
    protected $listen = [
        Registered::class => [
            SendEmailVerificationNotification::class,
        ],
        
        ProductApproved::class => [
            SendProductApprovalNotification::class,
        ],
        
        ProductRejected::class => [
            SendProductRejectionNotification::class,
        ],
        
        OrderStatusUpdated::class => [
            SendOrderStatusNotification::class,
        ],
        
        PayoutProcessed::class => [
            SendPayoutNotification::class,
        ],
        
        DisputeCreated::class => [
            SendDisputeNotification::class,
        ],
    ];

    /**
     * Register any events for your application.
     */
    public function boot(): void
    {
        //
    }

    /**
     * Determine if events and listeners should be automatically discovered.
     */
    public function shouldDiscoverEvents(): bool
    {
        return false;
    }
}
