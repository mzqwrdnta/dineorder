<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\MenuItemController;
use App\Http\Controllers\Api\TableController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\SettingController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// Auth routes
Route::post('auth/login', [AuthController::class, 'login']);
Route::post('auth/logout', [AuthController::class, 'logout']);
Route::get('auth/user', [AuthController::class, 'user']);
Route::get('auth/check', [AuthController::class, 'check']);

// Public routes (for customers)
Route::prefix('public')->group(function () {
    // Get table by number (for QR code scanning)
    Route::get('tables/{tableNumber}', [TableController::class, 'showByNumber']);

    // Get menu (categories with items)
    Route::get('categories', [CategoryController::class, 'index']);
    Route::get('menu', [MenuItemController::class, 'index']);
    Route::get('menu/featured', [MenuItemController::class, 'featured']);
    Route::get('menu/popular', [MenuItemController::class, 'popular']);
    Route::get('menu/{menuItem}', [MenuItemController::class, 'show']);

    // Create order (customer placing order)
    Route::post('orders', [OrderController::class, 'store']);

    // Track order
    Route::get('orders/{orderNumber}/track', [OrderController::class, 'showByNumber']);

    // Add items to existing order
    Route::post('orders/{order}/items', [OrderController::class, 'addItems']);

    // Get tax settings (public for cart calculation)
    Route::get('settings/tax', [SettingController::class, 'taxSettings']);
});

// Admin routes (protected)
Route::prefix('admin')->middleware('admin.auth')->group(function () {
    // Dashboard
    Route::get('dashboard', [DashboardController::class, 'index']);
    Route::get('dashboard/sales-report', [DashboardController::class, 'salesReport']);

    // Categories
    Route::apiResource('categories', CategoryController::class);
    Route::post('categories/reorder', [CategoryController::class, 'reorder']);

    // Menu Items
    Route::apiResource('menu-items', MenuItemController::class);
    Route::patch('menu-items/{menuItem}/toggle-availability', [MenuItemController::class, 'toggleAvailability']);

    // Tables
    Route::apiResource('tables', TableController::class);
    Route::patch('tables/{table}/status', [TableController::class, 'updateStatus']);
    Route::post('tables/{table}/generate-qr', [TableController::class, 'generateQrCode']);
    Route::post('tables/bulk-create', [TableController::class, 'bulkCreate']);

    // Orders
    Route::apiResource('orders', OrderController::class)->only(['index', 'show', 'destroy']);
    Route::patch('orders/{order}/status', [OrderController::class, 'updateStatus']);
    Route::patch('orders/{order}/payment', [OrderController::class, 'updatePayment']);
    Route::delete('orders/{order}/items/{item}', [OrderController::class, 'removeItem']);
    Route::get('orders-statistics', [OrderController::class, 'statistics']);
    Route::get('orders-kitchen', [OrderController::class, 'kitchen']);

    // Settings
    Route::get('settings', [SettingController::class, 'index']);
    Route::get('settings/tax', [SettingController::class, 'taxSettings']);
    Route::post('settings/tax', [SettingController::class, 'updateTaxSettings']);
    Route::get('settings/{key}', [SettingController::class, 'show']);
    Route::put('settings/{key}', [SettingController::class, 'update']);
});

