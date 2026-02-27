<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderHistoryController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\ReportController as AdminReportController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// redirect homepage to products catalog
Route::get('/', [ProductController::class, 'index']);

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::prefix('admin')->name('admin.')->middleware('role:admin')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard.index');
    // products and categories management
    Route::resource('products', AdminProductController::class);
    Route::resource('categories', AdminCategoryController::class);

    // product images deletion
    Route::delete('products/{product}/images/{image}', [AdminProductController::class, 'destroyImage'])->name('products.images.destroy');

    // orders and reports
    Route::resource('orders', AdminOrderController::class)->only(['index','show','update']);
    Route::get('reports/sales', [AdminReportController::class, 'sales'])->name('reports.sales');
    Route::get('reports/sales/{range}', [AdminReportController::class, 'salesByRange'])->name('reports.sales.range');

    // view users
    Route::get('users', [DashboardController::class, 'users'])->name('dashboard.users');
    Route::post('users/{user}/restore', [DashboardController::class, 'restore'])->name('dashboard.users.restore');

    // user management (names will be prefixed with admin.)
    Route::get('users/{user}/edit', [\App\Http\Controllers\Admin\UserController::class, 'edit'])->name('users.edit');
    Route::put('users/{user}', [\App\Http\Controllers\Admin\UserController::class, 'update'])->name('users.update');
    Route::delete('users/{user}', [\App\Http\Controllers\Admin\UserController::class, 'destroy'])->name('users.destroy');

    // review moderation
    Route::get('reviews', [\App\Http\Controllers\Admin\ReviewModerationController::class, 'index'])->name('reviews.index');
    Route::get('reviews/{review}', [\App\Http\Controllers\Admin\ReviewModerationController::class, 'show'])->name('reviews.show');
    Route::post('reviews/{review}/approve', [\App\Http\Controllers\Admin\ReviewModerationController::class, 'approve'])->name('reviews.approve');
    Route::post('reviews/{review}/reject', [\App\Http\Controllers\Admin\ReviewModerationController::class, 'reject'])->name('reviews.reject');
    Route::post('reviews/{review}/toggle', [\App\Http\Controllers\Admin\ReviewModerationController::class, 'toggle'])->name('reviews.toggle');

    // inventory management
    Route::get('inventory/low-stock', [\App\Http\Controllers\Admin\InventoryController::class, 'lowStock'])->name('inventory.low-stock');
});

Route::get('/user/dashboard', [DashboardController::class, 'userDashboard'])
    ->middleware('role:user')
    ->name('user.dashboard');

// user profile editing routes (accessible to any authenticated user)
Route::middleware('auth')->group(function () {
    Route::get('profile', [\App\Http\Controllers\UserProfileController::class, 'edit'])->name('user.profile.edit');
    Route::put('profile', [\App\Http\Controllers\UserProfileController::class, 'update'])->name('user.profile.update');
    Route::delete('profile/images/{image}', [\App\Http\Controllers\UserProfileController::class, 'deleteImage'])->name('user.profile.images.destroy');
});

// user-facing catalog
Route::get('products', [ProductController::class, 'index'])->name('products.index');
Route::get('products/{product}', [ProductController::class, 'show'])->name('products.show');
Route::post('cart', [CartController::class, 'add'])->name('cart.add');
Route::get('cart', [CartController::class, 'index'])->name('cart.index');
Route::patch('cart/{item}', [CartController::class, 'update'])->name('cart.update');
Route::delete('cart/{item}', [CartController::class, 'destroy'])->name('cart.destroy');
Route::get('checkout', [CartController::class, 'showCheckout'])->middleware('auth')->name('checkout.show');
Route::post('checkout', [CartController::class, 'checkout'])->name('checkout');
Route::get('orders', [OrderHistoryController::class, 'index'])->middleware('auth')->name('orders.index');
Route::get('orders/{order}', [OrderHistoryController::class, 'show'])->middleware('auth')->name('orders.show');
Route::post('orders/{order}/cancel', [OrderHistoryController::class, 'cancel'])->middleware('auth')->name('orders.cancel');
// reviews (authenticated users only)
Route::middleware('auth')->group(function () {
    Route::post('products/{product}/reviews', [ReviewController::class, 'store'])->name('reviews.store');
    Route::put('reviews/{review}', [ReviewController::class, 'update'])->name('reviews.update');
    Route::delete('reviews/{review}', [ReviewController::class, 'destroy'])->name('reviews.destroy');
});