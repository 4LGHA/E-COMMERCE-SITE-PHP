<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Vendor\VendorDashboardController;
use App\Http\Controllers\Logistics\LogisticsDashboardController;
use App\Http\Controllers\Finance\FinanceDashboardController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ReportController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    $user = auth()->user();
    
    if (!$user) {
        return redirect()->route('login');
    }
    
    // Redirect to role-specific dashboard
    return redirect()->route($user->getDashboardRoute());
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Admin Routes
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    
    // User Management
    Route::get('/users', [AdminDashboardController::class, 'users'])->name('users.index');
    Route::get('/users/{user}', [AdminDashboardController::class, 'showUser'])->name('users.show');
    Route::patch('/users/{user}/status', [AdminDashboardController::class, 'updateUserStatus'])->name('users.status');
    
    // Product Management
    Route::get('/products', [AdminDashboardController::class, 'products'])->name('products.index');
    Route::get('/products/pending', [AdminDashboardController::class, 'pendingProducts'])->name('products.pending');
    Route::patch('/products/{product}/approve', [AdminDashboardController::class, 'approveProduct'])->name('products.approve');
    Route::patch('/products/{product}/reject', [AdminDashboardController::class, 'rejectProduct'])->name('products.reject');
    
    // Commission Management
    Route::get('/commissions', [AdminDashboardController::class, 'commissions'])->name('commissions.index');
    Route::patch('/commissions/rates', [AdminDashboardController::class, 'updateCommissionRates'])->name('commissions.rates');
    
    // Reports
    Route::get('/reports', [ReportController::class, 'adminReports'])->name('reports.index');
    Route::get('/reports/revenue', [ReportController::class, 'revenueReport'])->name('reports.revenue');
    Route::get('/reports/vendors', [ReportController::class, 'vendorReport'])->name('reports.vendors');
});

// Vendor Routes
Route::middleware(['auth', 'vendor'])->prefix('vendor')->name('vendor.')->group(function () {
    Route::get('/dashboard', [VendorDashboardController::class, 'index'])->name('dashboard');
    
    // Product Management
    Route::resource('products', ProductController::class);
    Route::post('/products/{product}/submit', [ProductController::class, 'submitForApproval'])->name('products.submit');
    
    // Subscription Management
    Route::get('/subscription', [\App\Http\Controllers\Vendor\SubscriptionController::class, 'index'])->name('subscription.index');
    Route::get('/subscription/create', [\App\Http\Controllers\Vendor\SubscriptionController::class, 'create'])->name('subscription.create');
    Route::post('/subscription', [\App\Http\Controllers\Vendor\SubscriptionController::class, 'store'])->name('subscription.store');
    Route::post('/subscription/cancel', [\App\Http\Controllers\Vendor\SubscriptionController::class, 'cancel'])->name('subscription.cancel');
    Route::post('/subscription/reactivate', [\App\Http\Controllers\Vendor\SubscriptionController::class, 'reactivate'])->name('subscription.reactivate');
    Route::post('/subscription/payment-method', [\App\Http\Controllers\Vendor\SubscriptionController::class, 'updatePaymentMethod'])->name('subscription.payment-method');
    Route::get('/subscription/status', [\App\Http\Controllers\Vendor\SubscriptionController::class, 'status'])->name('subscription.status');
    Route::get('/subscription/invoice/{invoice}', [\App\Http\Controllers\Vendor\SubscriptionController::class, 'downloadInvoice'])->name('subscription.invoice');
    
    // Earnings & Payouts
    Route::get('/earnings', [VendorDashboardController::class, 'earnings'])->name('earnings.index');
    Route::get('/payouts', [VendorDashboardController::class, 'payouts'])->name('payouts.index');
    
    // Disputes
    Route::get('/disputes', [VendorDashboardController::class, 'disputes'])->name('disputes.index');
    Route::post('/disputes', [VendorDashboardController::class, 'createDispute'])->name('disputes.create');
});

// Logistics Routes
Route::middleware(['auth', 'logistics'])->prefix('logistics')->name('logistics.')->group(function () {
    Route::get('/dashboard', [LogisticsDashboardController::class, 'index'])->name('dashboard');
    
    // Order Management
    Route::get('/orders', [LogisticsDashboardController::class, 'orders'])->name('orders.index');
    Route::get('/orders/{order}', [LogisticsDashboardController::class, 'showOrder'])->name('orders.show');
    Route::patch('/orders/{order}/status', [LogisticsDashboardController::class, 'updateOrderStatus'])->name('orders.status');
    Route::post('/orders/{order}/delivery-confirmation', [LogisticsDashboardController::class, 'confirmDelivery'])->name('orders.confirm-delivery');
    
    // Delivery Tracking
    Route::get('/tracking', [LogisticsDashboardController::class, 'tracking'])->name('tracking.index');
    Route::post('/tracking/{order}/update', [LogisticsDashboardController::class, 'updateTracking'])->name('tracking.update');
});

// Finance Routes
Route::middleware(['auth', 'finance'])->prefix('finance')->name('finance.')->group(function () {
    Route::get('/dashboard', [FinanceDashboardController::class, 'index'])->name('dashboard');
    
    // Financial Reports
    Route::get('/reports', [FinanceDashboardController::class, 'reports'])->name('reports.index');
    Route::get('/reports/earnings', [FinanceDashboardController::class, 'earningsReport'])->name('reports.earnings');
    Route::get('/reports/payouts', [FinanceDashboardController::class, 'payoutsReport'])->name('reports.payouts');
    Route::get('/reports/transactions', [FinanceDashboardController::class, 'transactionsReport'])->name('reports.transactions');
    
    // Payout Management
    Route::get('/payouts', [FinanceDashboardController::class, 'payouts'])->name('payouts.index');
    Route::post('/payouts/process', [FinanceDashboardController::class, 'processPayouts'])->name('payouts.process');
    Route::post('/payouts/{payout}/approve', [FinanceDashboardController::class, 'approvePayout'])->name('payouts.approve');
});

// Payment Routes
Route::middleware('auth')->group(function () {
    Route::post('/orders/{order}/payment', [PaymentController::class, 'createOrderPayment'])->name('orders.payment');
});

// Public API Routes for webhooks
Route::post('/webhooks/stripe', [PaymentController::class, 'handleStripeWebhook'])->name('webhooks.stripe');

require __DIR__.'/auth.php';
