<?php

use App\Http\Controllers\Admin\BranchController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\ECommerceController;
use App\Http\Controllers\FlashSaleController;
use App\Http\Controllers\MyOrderController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController as PublicProductController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/health-check', function () {
    return response()->json([
        'status' => 'ok',
        'timestamp' => now()->toISOString(),
    ]);
})->name('health-check');

// E-commerce routes
Route::get('/', [ECommerceController::class, 'index'])->name('home');
Route::get('/category/{slug}', [CategoryController::class, 'show'])->name('category');
Route::get('/product/{slug}', [PublicProductController::class, 'show'])->name('product');
Route::get('/flash-sales', [FlashSaleController::class, 'index'])->name('flash-sales');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [ECommerceController::class, 'index'])->name('dashboard');
    Route::get('/my-orders', [MyOrderController::class, 'index'])->name('my-orders');

    // Order management (for store employees and admins)
    Route::resource('orders', OrderController::class)->except(['create', 'store', 'destroy']);

    // Chat system
    Route::resource('chat', ChatController::class, [
        'parameters' => ['chat' => 'conversation']
    ]);

    // Admin routes (add manual checks in controllers)
    Route::prefix('admin')->name('admin.')->group(function () {
        // User management
        Route::resource('users', UserController::class);
        
        // Branch management
        Route::resource('branches', BranchController::class);
        
        // Product management
        Route::resource('products', ProductController::class);
    });
});

require __DIR__.'/settings.php';
require __DIR__.'/auth.php';
