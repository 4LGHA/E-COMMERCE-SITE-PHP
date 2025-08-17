<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

/*
|--------------------------------------------------------------------------
| Console Routes
|--------------------------------------------------------------------------
|
| This file is where you may define all of your Closure based console
| commands. Each Closure is bound to a command instance allowing a
| simple approach to interacting with each command's IO methods.
|
*/

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('platform:setup', function () {
    $this->info('Setting up Platform Control & Revenue Management System...');
    
    // Run migrations
    $this->call('migrate');
    
    // Seed database
    $this->call('db:seed');
    
    // Clear caches
    $this->call('config:clear');
    $this->call('cache:clear');
    $this->call('view:clear');
    
    $this->info('Platform setup completed successfully!');
    $this->info('You can now access the platform at: ' . config('app.url'));
    $this->info('Default admin credentials: admin@bestlinkcollege.edu.ph / admin123');
    
})->purpose('Set up the platform with initial data');

Artisan::command('platform:reset', function () {
    if ($this->confirm('This will reset all data. Are you sure?')) {
        $this->info('Resetting platform data...');
        
        // Fresh migration
        $this->call('migrate:fresh');
        
        // Seed database
        $this->call('db:seed');
        
        // Clear caches
        $this->call('config:clear');
        $this->call('cache:clear');
        $this->call('view:clear');
        
        $this->info('Platform reset completed successfully!');
    }
})->purpose('Reset the platform to initial state');

Artisan::command('platform:stats', function () {
    $this->info('Platform Statistics:');
    $this->table(
        ['Metric', 'Count'],
        [
            ['Total Users', \App\Models\User::count()],
            ['Active Vendors', \App\Models\Vendor::approved()->count()],
            ['Total Products', \App\Models\Product::count()],
            ['Approved Products', \App\Models\Product::approved()->count()],
            ['Total Orders', \App\Models\Order::count()],
            ['Total Categories', \App\Models\Category::active()->count()],
            ['Pending Disputes', \App\Models\Dispute::open()->count()],
        ]
    );
})->purpose('Display platform statistics');
