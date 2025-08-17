<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * Define the application's command schedule.
     */
    protected function schedule(Schedule $schedule): void
    {
        // $schedule->command('inspire')->hourly();
        
        // Process pending payouts daily at 2 AM
        $schedule->command('payouts:process')->dailyAt('02:00');
        
        // Send commission reports weekly on Mondays
        $schedule->command('reports:commission')->weeklyOn(1, '09:00');
        
        // Clean up expired sessions and temporary files
        $schedule->command('cleanup:temp-files')->daily();
        
        // Update vendor subscription statuses
        $schedule->command('subscriptions:update-status')->hourly();
    }

    /**
     * Register the commands for the application.
     */
    protected function commands(): void
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}
