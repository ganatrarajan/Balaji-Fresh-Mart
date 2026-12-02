<?php

use App\Http\Controllers\Api\AdminAuthController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\SettingController;
use Illuminate\Support\Facades\Route;

// --- Public Product, Category & Settings Routes ---
Route::get('/products', [ProductController::class, 'index']);
Route::get('/categories', [CategoryController::class, 'index']);
Route::get('/settings', [SettingController::class, 'getSettings']);

// --- Customer Auth Routes ---
Route::post('/auth/check-phone', [AuthController::class, 'checkPhone']);
Route::post('/auth/send-otp', [AuthController::class, 'sendOtp']);
Route::post('/auth/register', [AuthController::class, 'registerWithOtp']);
Route::post('/auth/login-password', [AuthController::class, 'loginPassword']);
Route::post('/auth/login-otp', [AuthController::class, 'loginWithOtp']);
Route::post('/auth/reset-password', [AuthController::class, 'resetPassword']);

// --- Admin Auth Routes ---
Route::post('/admin/login', [AdminAuthController::class, 'login']);
Route::post('/admin/change-password', [AdminAuthController::class, 'changePassword']);
Route::post('/admin/reset-password', [AdminAuthController::class, 'resetPasswordWithOtp']);

// --- Order Placement (Public or Authenticated) ---
Route::post('/orders', [OrderController::class, 'store']);

// --- Authenticated Customer & Admin Routes ---
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/auth/profile', [AuthController::class, 'profile']);
    Route::post('/auth/update-profile', [AuthController::class, 'updateProfile']);
    Route::post('/auth/addresses', [AuthController::class, 'saveAddresses']);
    Route::post('/auth/change-password', [AuthController::class, 'changePassword']);
    Route::post('/auth/logout', [AuthController::class, 'logout']);
    Route::get('/orders/my-orders', [OrderController::class, 'myOrders']);
    Route::put('/orders/{id}', [OrderController::class, 'update']);
    Route::delete('/orders/{id}', [OrderController::class, 'destroy']);

    // Admin protected routes
    Route::get('/admin/stats', [AdminAuthController::class, 'stats']);
    Route::get('/admin/orders', [OrderController::class, 'adminOrders']);
    Route::put('/admin/orders/{id}/status', [OrderController::class, 'updateStatus']);
    
    // Admin product routes
    Route::post('/admin/products', [ProductController::class, 'store']);
    Route::put('/admin/products/{id}', [ProductController::class, 'update']);
    Route::delete('/admin/products/{id}', [ProductController::class, 'destroy']);

    // Admin category routes
    Route::get('/admin/categories', [CategoryController::class, 'adminIndex']);
    Route::post('/admin/categories', [CategoryController::class, 'store']);
    Route::put('/admin/categories/{id}', [CategoryController::class, 'update']);
    Route::put('/admin/categories/{id}/toggle', [CategoryController::class, 'toggle']);
    Route::delete('/admin/categories/{id}', [CategoryController::class, 'destroy']);

    // Admin settings & SMS test routes
    Route::post('/admin/settings', [SettingController::class, 'updateSettings']);
    Route::post('/admin/test-sms', [SettingController::class, 'testSms']);

    // Admin customer directory route
    Route::get('/admin/customers', [AdminAuthController::class, 'customers']);
});
