<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Broadcast;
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
use App\Http\Controllers\Admin\NewsletterController;
use App\Http\Controllers\Admin\NotificationController;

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

// Order placing (public checkout)
Route::post('/checkout', [OrderController::class, 'placeOrder']);
Route::post('/orders', [OrderController::class, 'placeOrder']);

// Newsletter subscription
Route::post('/newsletter', [NewsletterController::class, 'subscribe']);

Route::middleware('auth:sanctum')->group(function () {
    // Corrected: Move Broadcast routes inside the middleware group

    // Profile
    Route::get('/profile', [ProfileController::class, 'show']);
    Route::put('/profile', [ProfileController::class, 'update']);

    // Logout
    Route::post('/logout', [AuthController::class, 'logout']);

    // Roles & Permissions (only for admins but left here for now)
    Route::apiResource('roles', RoleController::class);
    Route::apiResource('permissions', PermissionController::class);

    // Orders unread status (for admins)
    Route::get('/admin/orders/unread', [AdminOrderController::class, 'unreadOrders']);
    Route::post('/admin/orders/{id}/mark-viewed', [AdminOrderController::class, 'markAsViewed']);

    // Admin-only newsletter management
    Route::get('/admin/newsletter-subscribers', [NewsletterController::class, 'index']);
    Route::delete('/admin/newsletter-subscribers/{id}', [NewsletterController::class, 'destroy']);
});

Route::middleware(['auth:sanctum', 'role:admin|super admin'])->prefix('admin')->group(function () {
    // Users
    Route::apiResource('users', AdminUserController::class);

    // Admin profile
    Route::get('/profile', [AdminProfileController::class, 'show']);
    Route::put('/profile', [AdminProfileController::class, 'update']);

    // Products
    Route::apiResource('dresses', DressController::class);
    Route::apiResource('accessories', AccessoryController::class);
    Route::apiResource('bags', BagController::class);
    Route::apiResource('shoes', ShoeController::class);

    // Customers
    Route::get('/customers', [AdminCustomerController::class, 'index']);
    Route::put('/customers/{id}', [AdminCustomerController::class, 'update']);
    Route::delete('/customers/{id}', [AdminCustomerController::class, 'destroy']);

    // Reviews
    Route::get('/review', [AdminReviewController::class, 'index']);
    Route::put('/review/{id}/approve', [AdminReviewController::class, 'approve']);
    Route::put('/review/{id}/reject', [AdminReviewController::class, 'reject']);
    Route::delete('/review/{id}', [AdminReviewController::class, 'destroy']);

    // Orders
    Route::get('/orders', [AdminOrderController::class, 'index']);
    Route::get('/orders/{order}', [AdminOrderController::class, 'show']);
    Route::put('/orders/{order}/status', [AdminOrderController::class, 'updateStatus']);
    Route::delete('/orders/{order}', [AdminOrderController::class, 'destroy']);

    // Notification routes
    Route::get('/notifications', [NotificationController::class, 'index']);
    Route::put('/notifications/{id}/read', [NotificationController::class, 'markAsRead']);
});
