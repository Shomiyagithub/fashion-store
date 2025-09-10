<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\AdminProfileController;
use App\Http\Controllers\Admin\AdminCustomerController;
use App\Http\Controllers\Admin\DressController;
use App\Http\Controllers\Admin\AccessoryController;
use App\Http\Controllers\Admin\BagController;
use App\Http\Controllers\Admin\ShoeController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\PermissionController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\NewArrivalController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\Admin\AdminReviewController;

// Public routes
Route::get('/dresses', [DressController::class, 'index']);
Route::get('/accessories', [AccessoryController::class, 'index']);
Route::get('/bags', [BagController::class, 'index']);
Route::get('/shoes', [ShoeController::class, 'index']);
Route::get('/reviews/{type}/{id}', [ReviewController::class, 'index']);
Route::post('/reviews/{type}/{id}', [ReviewController::class, 'store']);



Route::get('/sale', [SaleController::class, 'index']);
Route::get('/newarrivals', [NewArrivalController::class, 'index']);


// Public auth routes
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Authenticated routes
Route::middleware('auth:sanctum')->group(function () {

    // User profile
    Route::get('/profile', [ProfileController::class, 'show']);
    Route::put('/profile', [ProfileController::class, 'update']);

    // Logout
    Route::post('/logout', [AuthController::class, 'logout']);

    // Admin-only routes
    Route::middleware('role:admin')->prefix('admin')->group(function () {

        // Admin profile
        Route::get('/profile', [AdminProfileController::class, 'show']);
        Route::put('/profile', [AdminProfileController::class, 'update']);

        // Admin dresses
        Route::get('/dresses', [DressController::class, 'index']);
        Route::post('/dresses', [DressController::class, 'store']);
        Route::get('/dresses/{dress}', [DressController::class, 'show']);
        Route::put('/dresses/{dress}', [DressController::class, 'update']);
        Route::delete('/dresses/{dress}', [DressController::class, 'destroy']);

        // Admin accessories
        Route::get('accessories', [AccessoryController::class, 'index']);
        Route::post('accessories', [AccessoryController::class, 'store']);
        Route::get('accessories/{accessory}', [AccessoryController::class, 'show']);
        Route::put('accessories/{accessory}', [AccessoryController::class, 'update']);
        Route::delete('accessories/{accessory}', [AccessoryController::class, 'destroy']);

        // Admin Bags
        Route::get('bags', [BagController::class, 'index']);
        Route::post('bags', [BagController::class, 'store']);
        Route::get('bags/{bag}', [BagController::class, 'show']);
        Route::put('bags/{bag}', [BagController::class, 'update']);
        Route::delete('bags/{bag}', [BagController::class, 'destroy']);

        // Admin Shoes
        Route::get('shoes', [ShoeController::class, 'index']);
        Route::post('shoes', [ShoeController::class, 'store']);
        Route::get('shoes/{shoe}', [ShoeController::class, 'show']);
        Route::put('shoes/{shoe}', [ShoeController::class, 'update']);
        Route::delete('shoes/{shoe}', [ShoeController::class, 'destroy']);

        // Admin customers
        Route::get('/customers', [AdminCustomerController::class, 'index']);
        Route::put('/customers/{id}', [AdminCustomerController::class, 'update']);
        Route::delete('/customers/{id}', [AdminCustomerController::class, 'destroy']);

        // Roles & permissions
        Route::apiResource('roles', RoleController::class);
        Route::apiResource('permissions', PermissionController::class);

         // Reviews
        Route::get('/reviews', [AdminReviewController::class, 'index']);
        Route::put('/reviews/{id}/approve', [AdminReviewController::class, 'approve']);
        Route::put('/reviews/{id}/reject', [AdminReviewController::class, 'reject']);
        Route::delete('/reviews/{id}', [AdminReviewController::class, 'destroy']);
});
        // Roles
        Route::apiResource('roles', RoleController::class);

        // Permissions
        Route::apiResource('permissions', PermissionController::class);

});







