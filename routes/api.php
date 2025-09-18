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
use App\Http\Controllers\OrderController;
use App\Http\Controllers\Admin\AdminOrderController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\Admin\NewsletterController;

// Public routes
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
Route::post('/checkout', [OrderController::class, 'placeOrder']);
Route::post('/orders', [OrderController::class, 'placeOrder']);


// Public newsletter subscription
Route::post('/newsletter', [NewsletterController::class, 'subscribe']);

// Authenticated user routes
Route::middleware('auth:sanctum')->group(function () {
    // User profile
    Route::get('/profile', [ProfileController::class, 'show']);
    Route::put('/profile', [ProfileController::class, 'update']);

    // Logout
    Route::post('/logout', [AuthController::class, 'logout']);

    // Roles & Permissions
    Route::apiResource('roles', RoleController::class);
    Route::apiResource('permissions', PermissionController::class);

    // Admin-only newsletter management
    Route::get('/admin/newsletter-subscribers', [NewsletterController::class, 'index']);
    Route::delete('/admin/newsletter-subscribers/{id}', [NewsletterController::class, 'destroy']);
});

// Admin routes with role middleware
Route::middleware(['auth:sanctum', 'role:admin|super admin'])->prefix('admin')->group(function () {
    // Admin users
    Route::apiResource('users', AdminUserController::class);

    // Admin profile
    Route::get('/profile', [AdminProfileController::class, 'show']);
    Route::put('/profile', [AdminProfileController::class, 'update']);

    // Admin products
    Route::apiResource('dresses', DressController::class);
    Route::apiResource('accessories', AccessoryController::class);
    Route::apiResource('bags', BagController::class);
    Route::apiResource('shoes', ShoeController::class);

    // Admin customers
    Route::get('/customers', [AdminCustomerController::class, 'index']);
    Route::put('/customers/{id}', [AdminCustomerController::class, 'update']);
    Route::delete('/customers/{id}', [AdminCustomerController::class, 'destroy']);

    // Admin reviews
    Route::get('/review', [AdminReviewController::class, 'index']);
    Route::put('/review/{id}/approve', [AdminReviewController::class, 'approve']);
    Route::put('/review/{id}/reject', [AdminReviewController::class, 'reject']);
    Route::delete('/review/{id}', [AdminReviewController::class, 'destroy']);

    // Admin orders
    Route::get('/orders', [AdminOrderController::class, 'index']);
    Route::get('/orders/{order}', [AdminOrderController::class, 'show']);
    Route::put('/orders/{order}/status', [AdminOrderController::class, 'updateStatus']);
    Route::delete('/orders/{order}', [AdminOrderController::class, 'destroy']);

    // Notifications
    Route::get('/notifications', [NotificationController::class, 'index']);
    Route::put('/notifications/{id}/read', [NotificationController::class, 'markAsRead']);
    Route::get('/notifications/unread/count', [NotificationController::class, 'unreadCount']);
});
