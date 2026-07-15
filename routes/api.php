<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\SettingsController;

Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    Route::apiResource('products', ProductController::class);
    Route::apiResource('customers', CustomerController::class);
    
    Route::get('/orders', [OrderController::class, 'index']);
    Route::post('/orders', [OrderController::class, 'store']);

    Route::get('/inventory', [\App\Http\Controllers\InventoryController::class, 'index']);
    Route::post('/inventory', [\App\Http\Controllers\InventoryController::class, 'store']);

    Route::get('/dashboard/stats', [\App\Http\Controllers\DashboardController::class, 'getStats']);
    Route::get('/settings/organization', [SettingsController::class, 'getSettings']);
    Route::put('/settings/organization', [SettingsController::class, 'updateOrganization']);
    Route::get('/settings/available-modules', [SettingsController::class, 'getAvailableModules']);
    Route::get('/settings/modules', [SettingsController::class, 'getModules']);
    Route::post('/settings/modules/toggle', [SettingsController::class, 'toggleModule']);
    Route::post('/settings/modules/upload', [SettingsController::class, 'uploadModule']);

    Route::apiResource('accounting', \App\Http\Controllers\AccountingTransactionController::class);
    Route::apiResource('employees', \App\Http\Controllers\EmployeeController::class);
});
