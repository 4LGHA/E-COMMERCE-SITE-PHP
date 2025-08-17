<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\NotificationController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// Public API routes
Route::prefix('v1')->group(function () {
    // Public product endpoints
    Route::get('/products', [ProductController::class, 'index']);
    Route::get('/products/{product}', [ProductController::class, 'show']);
    Route::get('/categories', [ProductController::class, 'categories']);
    
    // System settings (public only)
    Route::get('/settings', function () {
        return response()->json(\App\Models\SystemSetting::getPublicSettings());
    });
});

// Authenticated API routes
Route::middleware('auth:sanctum')->prefix('v1')->group(function () {
    // Notifications
    Route::get('/notifications', [NotificationController::class, 'index']);
    Route::post('/notifications/{notification}/read', [NotificationController::class, 'markAsRead']);
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllAsRead']);
    
    // User-specific routes based on role
    Route::middleware('vendor')->prefix('vendor')->group(function () {
        Route::get('/products', [ProductController::class, 'vendorProducts']);
        Route::get('/orders', [OrderController::class, 'vendorOrders']);
        Route::get('/earnings', [OrderController::class, 'vendorEarnings']);
    });
    
    Route::middleware('logistics')->prefix('logistics')->group(function () {
        Route::get('/orders', [OrderController::class, 'logisticsOrders']);
        Route::post('/orders/{order}/update-status', [OrderController::class, 'updateOrderStatus']);
    });
    
    Route::middleware('admin')->prefix('admin')->group(function () {
        Route::get('/dashboard-stats', [OrderController::class, 'dashboardStats']);
        Route::get('/pending-approvals', [ProductController::class, 'pendingApprovals']);
    });
});
