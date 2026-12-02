<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\ChatbotController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\CouponController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReturnController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\TrackingController;
use App\Http\Controllers\WishlistController;
use App\Http\Controllers\Admin;
use Illuminate\Support\Facades\Route;

// ─── SEO & Utility ─────────────────────────────────────────────────────────
Route::get('/sitemap.xml', [SitemapController::class, 'sitemap'])->name('sitemap');
Route::get('/robots.txt',  [SitemapController::class, 'robots'])->name('robots');

// ─── Public Customer Routes ─────────────────────────────────────────────────
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/shop', [ProductController::class, 'index'])->name('shop');
Route::get('/shop/{slug}', [ProductController::class, 'category'])->name('shop.category');
Route::get('/product/{slug}', [ProductController::class, 'show'])->name('product.show');
Route::get('/search', [ProductController::class, 'search'])->name('search');
Route::get('/search/suggestions', [ProductController::class, 'suggestions'])->name('search.suggestions');

// ─── AI Shopping Assistant ─────────────────────────────────────────────────
// throttle:10,1 = max 10 messages per minute per visitor (protects our Gemini quota)
Route::post('/chatbot', [ChatbotController::class, 'chat'])
    ->middleware('throttle:10,1')
    ->name('chatbot');

// ─── Public Order Tracking ─────────────────────────────────────────────────
Route::get('/track', [TrackingController::class, 'index'])->name('track.index');
Route::post('/track', [TrackingController::class, 'track'])->name('track');

// ─── Blog (Public) ─────────────────────────────────────────────────────────
Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
Route::get('/blog/{slug}', [BlogController::class, 'show'])->name('blog.show');

// ─── Auth Routes ─────────────────────────────────────────────────────────────
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// ─── Authenticated Customer Routes ───────────────────────────────────────────
Route::middleware('auth')->group(function () {
    // Cart
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
    Route::post('/cart/update/{id}', [CartController::class, 'update'])->name('cart.update');
    Route::post('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');

    // Checkout
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');

    // Coupon
    Route::post('/coupon/apply', [CouponController::class, 'apply'])->name('coupon.apply');

    // Orders
    Route::get('/orders/{order}/confirmation', [OrderController::class, 'confirmation'])->name('order.confirmation');
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');

    // Payment (eSewa)
    Route::get('/pay/{order}', [PaymentController::class, 'pay'])->name('esewa.pay');
    Route::get('/esewa/success', [PaymentController::class, 'success'])->name('esewa.success');
    Route::get('/esewa/failure', [PaymentController::class, 'failure'])->name('esewa.failure');

    // Profile
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
    Route::post('/profile', [ProfileController::class, 'update'])->name('profile.update');

    // Customer Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/dashboard/profile', [DashboardController::class, 'updateProfile'])->name('dashboard.profile');
    Route::post('/dashboard/password', [DashboardController::class, 'updatePassword'])->name('dashboard.password');
    Route::post('/dashboard/addresses', [DashboardController::class, 'storeAddress'])->name('dashboard.addresses.store');
    Route::delete('/dashboard/addresses/{address}', [DashboardController::class, 'destroyAddress'])->name('dashboard.addresses.destroy');

    // Wishlist
    Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist.index');
    Route::post('/wishlist/toggle/{product}', [WishlistController::class, 'toggle'])->name('wishlist.toggle');

    // Reviews
    Route::post('/reviews', [ReviewController::class, 'store'])->name('reviews.store');
    Route::put('/reviews/{review}', [ReviewController::class, 'update'])->name('reviews.update');
    Route::delete('/reviews/{review}', [ReviewController::class, 'destroy'])->name('reviews.destroy');

    // Returns
    Route::get('/orders/{order}/return', [ReturnController::class, 'create'])->name('returns.create');
    Route::post('/orders/{order}/return', [ReturnController::class, 'store'])->name('returns.store');
});

// ─── Admin Routes ─────────────────────────────────────────────────────────────
Route::prefix('admin')->middleware(['auth', 'role:admin'])->name('admin.')->group(function () {
    Route::get('/dashboard', [Admin\DashboardController::class, 'index'])->name('dashboard');

    // Products & Categories
    // AI description generator (admin only, because it's inside this group; max 20/minute)
    Route::post('/products/generate-description', [Admin\ProductController::class, 'generateDescription'])
        ->middleware('throttle:20,1')
        ->name('products.generateDescription');
    Route::resource('products', Admin\ProductController::class);
    Route::resource('categories', Admin\CategoryController::class);

    // Orders
    Route::get('/orders', [Admin\OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [Admin\OrderController::class, 'show'])->name('orders.show');
    Route::post('/orders/{order}/status', [Admin\OrderController::class, 'updateStatus'])->name('orders.status');
    Route::post('/orders/{order}/tracking', [Admin\OrderController::class, 'updateTracking'])->name('orders.tracking');
    Route::post('/orders/{order}/mark-paid', [Admin\OrderController::class, 'markAsPaid'])->name('orders.markPaid');

    // Reviews
    Route::get('/reviews', [Admin\ReviewController::class, 'index'])->name('reviews.index');
    Route::post('/reviews/{review}/approve', [Admin\ReviewController::class, 'approve'])->name('reviews.approve');
    Route::post('/reviews/{review}/hide', [Admin\ReviewController::class, 'hide'])->name('reviews.hide');
    Route::delete('/reviews/{review}', [Admin\ReviewController::class, 'destroy'])->name('reviews.destroy');

    // Shipping Methods
    Route::resource('shipping', Admin\ShippingMethodController::class)->parameters(['shipping' => 'shipping']);

    // Coupons
    Route::resource('coupons', Admin\CouponController::class);

    // Returns
    Route::get('/returns', [Admin\ReturnController::class, 'index'])->name('returns.index');
    Route::get('/returns/{return}', [Admin\ReturnController::class, 'show'])->name('returns.show');
    Route::post('/returns/{return}/approve', [Admin\ReturnController::class, 'approve'])->name('returns.approve');
    Route::post('/returns/{return}/reject', [Admin\ReturnController::class, 'reject'])->name('returns.reject');
    Route::post('/returns/{return}/complete', [Admin\ReturnController::class, 'complete'])->name('returns.complete');

    // Inventory
    Route::get('/inventory', [Admin\InventoryController::class, 'index'])->name('inventory.index');
    Route::post('/inventory/{product}/adjust', [Admin\InventoryController::class, 'adjust'])->name('inventory.adjust');
    Route::get('/inventory/{product}/history', [Admin\InventoryController::class, 'history'])->name('inventory.history');

    // Blog / Posts
    Route::resource('posts', Admin\PostController::class);

    // Users
    Route::get('/users', [Admin\UserController::class, 'index'])->name('users.index');
    Route::get('/users/{user}', [Admin\UserController::class, 'show'])->name('users.show');
    Route::delete('/users/{user}', [Admin\UserController::class, 'destroy'])->name('users.destroy');

    // Settings
    Route::get('/settings', [Admin\SettingController::class, 'index'])->name('settings.index');
    Route::post('/settings', [Admin\SettingController::class, 'update'])->name('settings.update');
});


