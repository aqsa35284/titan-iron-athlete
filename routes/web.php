<?php

use App\Http\Controllers\AccountOrderController;
use App\Http\Controllers\AccountProfileController;
use App\Http\Controllers\Admin\AchievementController as AdminAchievementController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\CoachingInquiryController as AdminCoachingInquiryController;
use App\Http\Controllers\Admin\CouponController as AdminCouponController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\JourneyEntryController as AdminJourneyEntryController;
use App\Http\Controllers\Admin\LifestylePostController as AdminLifestylePostController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\CoachingInquiryController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\OrderTrackingController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PasswordResetController;
use App\Http\Controllers\PaymentWebhookController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProductReviewController;
use App\Http\Controllers\WishlistController;
use Illuminate\Support\Facades\Route;

// Public Brand & Storefront
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/journey', [PageController::class, 'journey'])->name('pages.journey');
Route::get('/achievements', [PageController::class, 'achievements'])->name('pages.achievements');
Route::get('/lifestyle', [PageController::class, 'lifestyle'])->name('pages.lifestyle');
Route::get('/store', [PageController::class, 'store'])->name('store.index');
Route::get('/calculators', [PageController::class, 'calculators'])->name('pages.calculators');
Route::get('/coaching', [PageController::class, 'coaching'])->name('pages.coaching');
Route::get('/products/{product:slug}', [ProductController::class, 'show'])->name('products.show');
Route::post('/products/{product:slug}/reviews', [ProductReviewController::class, 'store'])
    ->middleware('auth')
    ->name('products.reviews.store');

// Wishlist
Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist.index');
Route::post('/wishlist/toggle/{product}', [WishlistController::class, 'toggle'])->name('wishlist.toggle');
Route::post('/wishlist/move-to-cart/{product}', [WishlistController::class, 'moveToCart'])->name('wishlist.move-to-cart');

// Info, Support & Legal Pages
Route::get('/contact', [PageController::class, 'contact'])->name('pages.contact');
Route::get('/shipping-returns', [PageController::class, 'shippingReturns'])->name('pages.shipping-returns');
Route::get('/privacy-policy', [PageController::class, 'privacy'])->name('pages.privacy');
Route::get('/terms-of-service', [PageController::class, 'terms'])->name('pages.terms');

// Public Order Tracking
Route::get('/track-order', [OrderTrackingController::class, 'index'])->name('orders.track');
Route::post('/track-order', [OrderTrackingController::class, 'lookup'])
    ->middleware('throttle:login')
    ->name('orders.track.lookup');

// 1-on-1 Coaching Inquiries
Route::post('/coaching/inquiries', [CoachingInquiryController::class, 'store'])
    ->middleware('throttle:checkout')
    ->name('coaching.store');

// Cart, Coupons & Checkout
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::get('/cart/json', [CartController::class, 'json'])->name('cart.json');
Route::post('/cart/items', [CartController::class, 'store'])->name('cart.items.store');
Route::patch('/cart/items/{item}', [CartController::class, 'update'])->name('cart.items.update');
Route::delete('/cart/items/{item}', [CartController::class, 'destroy'])->name('cart.items.destroy');
Route::post('/cart/coupon', [CartController::class, 'applyCoupon'])->name('cart.coupon.store');
Route::delete('/cart/coupon', [CartController::class, 'removeCoupon'])->name('cart.coupon.destroy');

Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
Route::post('/checkout', [CheckoutController::class, 'store'])
    ->middleware('throttle:checkout')
    ->name('checkout.store');
Route::get('/order/confirmation/{reference}', [CheckoutController::class, 'confirmation'])->name('order.confirmation');

// Payment Webhook (HMAC signed, CSRF exempted in bootstrap/app.php)
Route::post('/webhooks/payment', [PaymentWebhookController::class, 'handle'])->name('webhooks.payment');

// Authentication
Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:login')->name('login.attempt');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:login')->name('register.store');

    Route::get('/forgot-password', [PasswordResetController::class, 'showLinkRequestForm'])->name('password.request');
    Route::post('/forgot-password', [PasswordResetController::class, 'sendResetLinkEmail'])->middleware('throttle:login')->name('password.email');
    Route::get('/reset-password/{token}', [PasswordResetController::class, 'showResetForm'])->name('password.reset');
    Route::post('/reset-password', [PasswordResetController::class, 'reset'])->middleware('throttle:login')->name('password.update');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Customer Account, Profile & Order History
Route::middleware('auth')->prefix('account')->name('account.')->group(function (): void {
    Route::get('/orders', [AccountOrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{reference}', [AccountOrderController::class, 'show'])->name('orders.show');

    Route::get('/profile', [AccountProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [AccountProfileController::class, 'update'])->name('profile.update');
    Route::put('/password', [AccountProfileController::class, 'updatePassword'])->name('password.update');
});

// Protected Admin Dashboard
Route::middleware(['auth', 'admin', 'throttle:admin'])->prefix('admin')->name('admin.')->group(function (): void {
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

    Route::resource('products', AdminProductController::class)->except(['show']);
    Route::patch('products/{product}/toggle-featured', [AdminProductController::class, 'toggleFeatured'])
        ->name('products.toggle-featured');
    Route::delete('products/{product}/images/{image}', [AdminProductController::class, 'destroyImage'])
        ->name('products.images.destroy');
    Route::delete('products/{product}/variants/{variant}', [AdminProductController::class, 'destroyVariant'])
        ->name('products.variants.destroy');

    Route::resource('categories', AdminCategoryController::class)->except(['show']);
    Route::resource('coupons', AdminCouponController::class)->except(['show']);
    Route::resource('journey', AdminJourneyEntryController::class)->except(['show']);
    Route::resource('achievements', AdminAchievementController::class)->except(['show']);
    Route::resource('lifestyle', AdminLifestylePostController::class)->except(['show']);
    Route::patch('lifestyle/{lifestyle}/toggle-featured', [AdminLifestylePostController::class, 'toggleFeatured'])
        ->name('lifestyle.toggle-featured');

    Route::get('orders', [AdminOrderController::class, 'index'])->name('orders.index');
    Route::get('orders/{order}', [AdminOrderController::class, 'show'])->name('orders.show');
    Route::patch('orders/{order}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.status');
    Route::post('orders/{order}/verify-payment', [AdminOrderController::class, 'verifyPayment'])->name('orders.verify-payment');
    Route::post('orders/{order}/reject-payment', [AdminOrderController::class, 'rejectPayment'])->name('orders.reject-payment');
    Route::get('orders/{order}/payment-proof', [AdminOrderController::class, 'paymentProof'])->name('orders.payment-proof');

    Route::get('coaching', [AdminCoachingInquiryController::class, 'index'])->name('coaching.index');
    Route::get('coaching/{inquiry}', [AdminCoachingInquiryController::class, 'show'])->name('coaching.show');
    Route::patch('coaching/{inquiry}', [AdminCoachingInquiryController::class, 'update'])->name('coaching.update');
    Route::delete('coaching/{inquiry}', [AdminCoachingInquiryController::class, 'destroy'])->name('coaching.destroy');
});
