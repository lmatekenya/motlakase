<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ElectricityController;
use App\Http\Controllers\ElectricityBkController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HealthController;
use App\Http\Controllers\TransactionController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

// Public Health & Status Endpoints
Route::get('/health', [HealthController::class, 'health']);
Route::get('/status', [HealthController::class, 'status']);

// Authentication Routes (Public)
Route::prefix('auth')->group(function () {
    Route::post('/login', [AuthController::class, 'login']);
    
    // Protected authentication routes
    Route::middleware('auth:api')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout']);
        Route::get('/me', [AuthController::class, 'me']);
        Route::post('/refresh-token', [AuthController::class, 'refreshToken']);
    });
});

// Electricity Routes
Route::prefix('electricity')->group(function () {
    // Public routes
    Route::post('/verify-customer', [ElectricityController::class, 'verifycustomer']);
    
    // Protected routes (require authentication)
    Route::middleware('auth:api')->group(function () {
        Route::post('/purchase', [ElectricityController::class, 'buyelectricity']);
        Route::post('/purchase-production', [ElectricityBkController::class, 'buyelectricityTest']);
    });
});

// Transaction Routes (Protected)
Route::prefix('transactions')->middleware('auth:api')->group(function () {
    Route::get('/', [TransactionController::class, 'index']);
    Route::get('/statistics', [TransactionController::class, 'statistics']);
    Route::get('/{id}', [TransactionController::class, 'show']);
    Route::get('/transaction-id/{transactionId}', [TransactionController::class, 'findByTransactionId']);
});

// Legacy Routes (for backward compatibility)
Route::post('/verifiyCustomer', [ElectricityController::class, 'verifycustomer']); // Typo kept for compatibility
Route::post('/verifyCustomer', [ElectricityController::class, 'verifycustomer']); // Corrected version
Route::middleware('auth:api')->post('/buyelectricity', [ElectricityController::class, 'buyelectricity']);
Route::middleware('auth:api')->post('/buyelectricityprod', [ElectricityBkController::class, 'buyelectricityTest']);
Route::post('/mvumba', [ElectricityController::class, 'buyelectricity']);
