<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\AdminProfileController;
use App\Http\Controllers\Admin\AdminCustomerController;
use App\Http\Controllers\Admin\DressController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\PermissionController;

Route::get('/dresses', [DressController::class, 'index']);
Route::get('/dresses/{dress}', [DressController::class, 'show']); 

// Public auth routes
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    // User profile
    Route::get('/profile', [ProfileController::class, 'show']);
    Route::put('/profile', [ProfileController::class, 'update']);

    // Logout
    Route::post('/logout', [AuthController::class, 'logout']);

    // Admin-only routes
    Route::middleware('role:admin')->group(function () {
        // Admin profile
        Route::get('/admin/profile', [AdminProfileController::class, 'show']);
        Route::put('/admin/profile', [AdminProfileController::class, 'update']);

        // Admin dresses
        Route::post('/dresses', [DressController::class, 'store']);
        Route::put('/dresses/{dress}', [DressController::class, 'update']);
        Route::delete('/dresses/{dress}', [DressController::class, 'destroy']);

        // Customers
        Route::get('/admin/customers', [AdminCustomerController::class, 'index']);
        Route::put('/admin/customers/{id}', [AdminCustomerController::class, 'update']);
        Route::delete('/admin/customers/{id}', [AdminCustomerController::class, 'destroy']);

        // Roles & permissions
        Route::apiResource('roles', RoleController::class);
        Route::apiResource('permissions', PermissionController::class);
    });
});
