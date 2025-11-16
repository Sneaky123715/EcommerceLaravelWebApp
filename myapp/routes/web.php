<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\MealKitController;
use App\Http\Controllers\SubscriptionController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('welcome');

// Public Shop Route (no auth required)
Route::get('/shop', [ProductController::class, 'shop'])->name('shop.index');

// Static Pages
Route::get('/about-us', function () {
    return view('pages.about-us');
})->name('about-us');

Route::get('/help-center', function () {
    return view('pages.help-center');
})->name('help-center');

Route::get('/contact', function () {
    return view('pages.contact');
})->name('contact');

Route::get('/terms-conditions', function () {
    return view('pages.terms-conditions');
})->name('terms-conditions');

Route::get('/privacy-policy', function () {
    return view('pages.privacy-policy');
})->name('privacy-policy');

Route::get('/cashback-terms', function () {
    return view('pages.cashback-terms');
})->name('cashback-terms');

Route::get('/security', function () {
    return view('pages.security');
})->name('security');

Route::get('/partner-with-us', function () {
    return view('pages.partner-with-us');
})->name('partner-with-us');

Route::get('/careers', function () {
    return view('pages.careers');
})->name('careers');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Shop Routes
Route::get('/products', function () {
    return view('shop.index');
})->name('shop.index');

// Public Shopping Cart Routes (no auth required)
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
Route::post('/cart/update/{productId}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/cart/remove/{productId}', [CartController::class, 'remove'])->name('cart.remove');
Route::delete('/cart/clear', [CartController::class, 'clear'])->name('cart.clear');
Route::get('/cart/count', [CartController::class, 'count'])->name('cart.count');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Meal Kit & Subscription Routes
    Route::resource('meal-kits', MealKitController::class);
    Route::resource('subscriptions', SubscriptionController::class);
    Route::post('/subscriptions/checkout', [SubscriptionController::class, 'checkout'])->name('subscriptions.checkout');
    Route::get('/subscription-guide', function () {
        return view('subscription-guide');
    })->name('subscription.guide');

    // Checkout Routes
    Route::get('/checkout', [OrderController::class, 'checkout'])->name('checkout.index');
    Route::post('/checkout', [OrderController::class, 'place'])->name('checkout.place');
    Route::get('/orders/{id}', [OrderController::class, 'show'])->name('orders.show');
    Route::get('/my-orders', [OrderController::class, 'myOrders'])->name('orders.my');
});

// === ADMIN ROUTES ===
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    // Admin Dashboard
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    // Product Management
    Route::resource('products', ProductController::class);

    // Category Management
    Route::resource('categories', CategoryController::class);

    // Order Management
    Route::get('/orders', [AdminController::class, 'orders'])->name('orders.index');
    Route::get('/orders/{order}', [AdminController::class, 'showOrder'])->name('orders.show');
    Route::patch('/orders/{order}/status', [AdminController::class, 'updateOrderStatus'])->name('orders.updateStatus');
});

require __DIR__.'/auth.php';

// Sliding Puzzle Captcha Routes
use App\Http\Controllers\SlidingPuzzleCaptchaController;

Route::middleware('web')->group(function () {
    Route::prefix('sliding-puzzle')->name('sliding.puzzle.')->group(function () {
        Route::get('/generate', [SlidingPuzzleCaptchaController::class, 'generate'])->name('generate');
        Route::post('/verify', [SlidingPuzzleCaptchaController::class, 'verify'])->name('verify');
    });
});
