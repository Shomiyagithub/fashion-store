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
use App\Http\Controllers\OrderController; // Frontend order controller
use App\Http\Controllers\Admin\AdminOrderController; // Admin order controller

//
Route::get('/dresses', [DressController::class, 'index']);
Route::get('/accessories', [AccessoryController::class, 'index']);
Route::get('/bags', [BagController::class, 'index']);
Route::get('/shoes', [ShoeController::class, 'index']);
Route::get('/reviews/{type}/{id}', [ReviewController::class, 'index']);
Route::post('/reviews/{type}/{id}', [ReviewController::class, 'store']);
Route::get('/sale', [SaleController::class, 'index']);
Route::get('/newarrivals', [NewArrivalController::class, 'index']);

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);


Route::middleware('auth:sanctum')->group(function () {

    // User profile
    Route::get('/profile', [ProfileController::class, 'show']);
    Route::put('/profile', [ProfileController::class, 'update']);

    // Logout
    Route::post('/logout', [AuthController::class, 'logout']);

    // Checkout
    Route::post('/checkout', [OrderController::class, 'placeOrder']);

    // Roles & Permissions
    Route::apiResource('roles', RoleController::class);
    Route::apiResource('permissions', PermissionController::class);


});

Route::middleware(['auth:sanctum', 'role:admin'])->prefix('admin')->group(function () {

    // Admin profile
    Route::get('/profile', [AdminProfileController::class, 'show']);
    Route::put('/profile', [AdminProfileController::class, 'update']);

    // Admin products
    Route::prefix('dresses')->group(function () {
        Route::get('/', [DressController::class, 'index']);
        Route::post('/', [DressController::class, 'store']);
        Route::get('{dress}', [DressController::class, 'show']);
        Route::put('{dress}', [DressController::class, 'update']);
        Route::delete('{dress}', [DressController::class, 'destroy']);
    });

    Route::prefix('accessories')->group(function () {
        Route::get('/', [AccessoryController::class, 'index']);
        Route::post('/', [AccessoryController::class, 'store']);
        Route::get('{accessory}', [AccessoryController::class, 'show']);
        Route::put('{accessory}', [AccessoryController::class, 'update']);
        Route::delete('{accessory}', [AccessoryController::class, 'destroy']);
    });

    Route::prefix('bags')->group(function () {
        Route::get('/', [BagController::class, 'index']);
        Route::post('/', [BagController::class, 'store']);
        Route::get('{bag}', [BagController::class, 'show']);
        Route::put('{bag}', [BagController::class, 'update']);
        Route::delete('{bag}', [BagController::class, 'destroy']);
    });

    Route::prefix('shoes')->group(function () {
        Route::get('/', [ShoeController::class, 'index']);
        Route::post('/', [ShoeController::class, 'store']);
        Route::get('{shoe}', [ShoeController::class, 'show']);
        Route::put('{shoe}', [ShoeController::class, 'update']);
        Route::delete('{shoe}', [ShoeController::class, 'destroy']);
    });

    // Admin customers
    Route::get('/customers', [AdminCustomerController::class, 'index']);
    Route::put('/customers/{id}', [AdminCustomerController::class, 'update']);
    Route::delete('/customers/{id}', [AdminCustomerController::class, 'destroy']);


    // Admin reviews
    Route::get('/reviews', [AdminReviewController::class, 'index']);
    Route::put('/reviews/{id}/approve', [AdminReviewController::class, 'approve']);
    Route::put('/reviews/{id}/reject', [AdminReviewController::class, 'reject']);
    Route::delete('/reviews/{id}', [AdminReviewController::class, 'destroy']);

    // Admin orders
    Route::get('/orders', [AdminOrderController::class, 'index']);
    Route::get('/orders/{order}', [AdminOrderController::class, 'show']);
    Route::put('/orders/{order}/status', [AdminOrderController::class, 'updateStatus']);
    Route::delete('/orders/{order}', [AdminOrderController::class, 'destroy']);
});




