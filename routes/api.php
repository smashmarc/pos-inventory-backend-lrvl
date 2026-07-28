<?php

use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\LogController;
use App\Http\Controllers\Api\V1\ProductLotController;
use App\Http\Controllers\Api\V1\CategoryController;
use App\Http\Controllers\Api\V1\CustomerController;
use App\Http\Controllers\Api\V1\ProductController;
use App\Http\Controllers\Api\V1\PurchaseOrderController;
use App\Http\Controllers\Api\V1\ReportController;
use App\Http\Controllers\Api\V1\StockController;
use App\Http\Controllers\Api\V1\StockMovementController;
use App\Http\Controllers\Api\V1\SupplierController;
use App\Http\Controllers\Api\V1\TransactionController;
use App\Http\Controllers\Api\V1\PermissionController;
use App\Http\Controllers\Api\V1\RoleController;
use App\Http\Controllers\Api\V1\UserController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {

    // Auth (public)
    Route::prefix('auth')->controller(AuthController::class)->group(function () {
        Route::post('register', 'register');
        Route::post('login', 'login');

        Route::middleware('auth:api')->group(function () {
            Route::post('logout', 'logout');
            Route::post('refresh', 'refresh');
            Route::get('me', 'me');
        });
    });

    // Protected routes
    Route::middleware('auth:api')->group(function () {

        // Categories
        Route::apiResource('categories', CategoryController::class);

        // Customers
        Route::get('customers/{customer}/transactions', [CustomerController::class, 'transactions']);
        Route::apiResource('customers', CustomerController::class);

        // Products
        Route::apiResource('products', ProductController::class);

        // Product Lots
        Route::apiResource('products/{product}/lots', ProductLotController::class)->except(['show']);

        // Stock (nested under products)
        Route::prefix('products/{product}')->group(function () {
            Route::get('stock', [StockController::class, 'show']);
            Route::post('stock/adjust', [StockController::class, 'adjust']);
        });

        // Suppliers
        Route::apiResource('suppliers', SupplierController::class);

        // Stock Movements (read-only)
        Route::get('stock-movements', [StockMovementController::class, 'index']);
        Route::get('stock-movements/{stockMovement}', [StockMovementController::class, 'show']);

        // Purchase Orders
        Route::post('purchase-orders/{purchase_order}/submit',           [PurchaseOrderController::class, 'submitForApproval']);
        Route::post('purchase-orders/{purchase_order}/approve',          [PurchaseOrderController::class, 'approve']);
        Route::post('purchase-orders/{purchase_order}/send',             [PurchaseOrderController::class, 'send']);
        Route::post('purchase-orders/{purchase_order}/cancel',           [PurchaseOrderController::class, 'cancel']);
        Route::post('purchase-orders/{purchase_order}/confirm-supplier', [PurchaseOrderController::class, 'confirmSupplier']);
        Route::post('purchase-orders/{purchase_order}/receive',          [PurchaseOrderController::class, 'receive']);
        Route::post('purchase-orders/{purchase_order}/close',            [PurchaseOrderController::class, 'close']);
        Route::apiResource('purchase-orders', PurchaseOrderController::class);

        // Reports
        Route::prefix('reports')->controller(ReportController::class)->group(function () {
            Route::get('low-stock', 'lowStock');
            Route::get('stock-movements', 'stockMovements');
            Route::get('valuation', 'valuation');
            Route::get('expiring-lots', 'expiringLots');
            Route::get('{report}/export', 'export');
        });

        // POS Transactions
        Route::get('pos/transactions/summary', [TransactionController::class, 'summary']);
        Route::post('pos/transactions/{transaction}/void', [TransactionController::class, 'void']);
        Route::apiResource('pos/transactions', TransactionController::class)->only(['index', 'store', 'show']);

        // Users
        Route::post('users/{user}/deactivate', [UserController::class, 'deactivate']);
        Route::apiResource('users', UserController::class);

        // Roles
        Route::post('roles/{role}/sync-permissions', [RoleController::class, 'syncPermissions']);
        Route::apiResource('roles', RoleController::class);

        // Permissions
        Route::apiResource('permissions', PermissionController::class);

        // System log
        Route::get('logs', [LogController::class, 'index']);
        Route::delete('logs', [LogController::class, 'clear']);
    });
});
