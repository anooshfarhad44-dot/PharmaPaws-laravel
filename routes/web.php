<?php

use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Chemist\DashboardController as ChemistDashboardController;
use App\Http\Controllers\Chemist\OrderController as ChemistOrderController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Shop\CartController;
use App\Http\Controllers\Shop\CheckoutController;
use App\Http\Controllers\Shop\HomeController;
use App\Http\Controllers\Shop\OrderController;
use App\Http\Controllers\Shop\ProductController;
use App\Http\Controllers\Shop\ReviewController;
use App\Http\Controllers\Shop\StripeWebhookController;
use App\Http\Controllers\Shop\WishlistController;
use App\Http\Controllers\ChatController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Shop Routes
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/products/{slug}', [ProductController::class, 'show'])->name('products.show');

// Public Profile Routes
Route::get('/chemist/{user}', [ProfileController::class, 'chemistProfile'])->name('chemist.profile');
Route::get('/customer/{user}', [ProfileController::class, 'customerProfile'])->name('customer.profile');

Route::prefix('cart')->name('cart.')->group(function () {
    Route::get('/', [CartController::class, 'index'])->name('index')
        ->middleware('prevent.admin.orders');
    Route::post('/add/{product}', [CartController::class, 'add'])->name('add')
        ->middleware('prevent.admin.orders');
    Route::patch('/items/{itemId}', [CartController::class, 'update'])->name('update')
        ->middleware('prevent.admin.orders');
    Route::delete('/items/{itemId}', [CartController::class, 'remove'])->name('remove')
        ->middleware('prevent.admin.orders');
    Route::delete('/', [CartController::class, 'clear'])->name('clear')
        ->middleware('prevent.admin.orders');
});

/*
|--------------------------------------------------------------------------
| Stripe Webhook (CSRF exempt in bootstrap/app.php)
|--------------------------------------------------------------------------
*/
Route::post('/stripe/webhook', [StripeWebhookController::class, 'handle'])
    ->name('stripe.webhook');

/*
|--------------------------------------------------------------------------
| Authenticated Shop Routes
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/dashboard', [OrderController::class, 'index'])->name('dashboard');

    // Checkout
    Route::get('/checkout', [CheckoutController::class, 'show'])->name('checkout.show')
        ->middleware('prevent.admin.orders');
    Route::post('/checkout', [CheckoutController::class, 'process'])
        ->middleware('throttle:10,1', 'prevent.admin.orders')
        ->name('checkout.process');
    Route::get('/checkout/success', [CheckoutController::class, 'success'])->name('checkout.success')
        ->middleware('prevent.admin.orders');
    Route::get('/checkout/cancel/{order}', [CheckoutController::class, 'cancel'])->name('checkout.cancel')
        ->middleware('prevent.admin.orders');

    // Orders
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{orderNumber}', [OrderController::class, 'show'])->name('orders.show');

    // Wishlist
    Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist.index');
    Route::post('/wishlist/toggle/{product}', [WishlistController::class, 'toggle'])->name('wishlist.toggle');

    // Reviews
    Route::post('/products/{product}/reviews', [ReviewController::class, 'store'])
        ->middleware('throttle:5,1')
        ->name('reviews.store');
});

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

    Route::resource('products', AdminProductController::class)->except('show');
    Route::resource('categories', AdminCategoryController::class)->except('show');
    Route::resource('users', AdminUserController::class)->only(['index', 'destroy']);

    Route::get('/orders', [AdminOrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{orderNumber}', [AdminOrderController::class, 'show'])->name('orders.show');
    Route::patch('/orders/{orderNumber}/status', [AdminOrderController::class, 'updateStatus'])
        ->name('orders.status');
});

/*
|--------------------------------------------------------------------------
| Chemist Routes
|--------------------------------------------------------------------------
*/
Route::prefix('chemist')->name('chemist.')->middleware(['auth', 'chemist'])->group(function () {
    Route::get('/', [ChemistDashboardController::class, 'index'])->name('dashboard');
    Route::resource('products', AdminProductController::class)->except('show');
    
    Route::get('/orders', [ChemistOrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{orderNumber}', [ChemistOrderController::class, 'show'])->name('orders.show');
    Route::patch('/orders/{orderNumber}/status', [ChemistOrderController::class, 'updateStatus'])
        ->name('orders.status');
});

// Chat Routes
Route::middleware(['auth'])->group(function () {
    Route::get('/chat', [ChatController::class, 'index'])->name('chat.index');
    Route::get('/chat/{room}', [ChatController::class, 'show'])->name('chat.show');
    Route::post('/chat/{room}/messages', [ChatController::class, 'sendMessage'])->name('chat.messages.send');
    Route::post('/chat/initiate', [ChatController::class, 'initiateChat'])->name('chat.initiate');
});

require __DIR__.'/auth.php';
