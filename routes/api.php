<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\AdminProfileController;
use App\Http\Controllers\Admin\AdminCustomerController;
use App\Http\Controllers\Admin\DressController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\PermissionController;

// Public
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Protected
Route::middleware('auth:sanctum')->group(function () {
    // User profile
    Route::get('/profile', [ProfileController::class, 'show']);
    Route::put('/profile', [ProfileController::class, 'update']);

    // Logout
    Route::post('/logout', [AuthController::class, 'logout']);

    // Admin-only routes
    // Route::middleware('role:admin')->group(function () {
        // Admin profile
    Route::middleware('role:admin')->group(function () {
        Route::get('/admin/userprofile', [AdminProfileController::class, 'show']);
        Route::put('/admin/userprofile', [AdminProfileController::class, 'update']);

   });

        // Dresses
        Route::apiResource('dresses', DressController::class);



        // Customers
        Route::get('/admin/customers', [AdminCustomerController::class, 'index']);
        Route::put('/admin/customers/{id}', [AdminCustomerController::class, 'update']);
        Route::delete('/admin/customers/{id}', [AdminCustomerController::class, 'destroy']);


        // Roles
        Route::apiResource('roles', RoleController::class);

        // Permissions
        Route::apiResource('permissions', PermissionController::class);
});






