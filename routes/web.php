<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SaaSController;

// Main Single Page Application UI view
Route::get('/', function () {
    return view('dashboard');
});

// JSON API routes for frontend data interaction
Route::get('/api/dashboard-data', [SaaSController::class, 'getDashboardData']);
Route::post('/api/onboard-tenant', [SaaSController::class, 'onboardTenant']);
Route::post('/api/tenant/{id}/toggle-status', [SaaSController::class, 'updateTenantStatus']);
Route::post('/api/tenant/{id}/white-label', [SaaSController::class, 'updateTenantWhiteLabel']);
Route::post('/api/product/save', [SaaSController::class, 'saveProduct']);
Route::delete('/api/product/{id}', [SaaSController::class, 'deleteProduct']);
Route::post('/api/order/place', [SaaSController::class, 'placeOrder']);
Route::post('/api/order/{id}/status', [SaaSController::class, 'updateOrderStatus']);
Route::post('/api/order/{id}/settle', [SaaSController::class, 'settlePayment']);
Route::post('/api/order/{id}/split', [SaaSController::class, 'splitPayment']);
Route::post('/api/inventory/transaction', [SaaSController::class, 'logInventoryTransaction']);
Route::post('/api/staff/{id}/shift', [SaaSController::class, 'updateStaffShift']);
Route::post('/api/login', [SaaSController::class, 'login']);
Route::post('/api/staff/save', [SaaSController::class, 'saveStaff']);
