<?php

use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\CustomerAuthController;
use App\Http\Controllers\Frontend\AboutPageController;
use App\Http\Controllers\Frontend\BlogController;
use App\Http\Controllers\Frontend\ContactController;
use App\Http\Controllers\Frontend\FaqController;
use App\Http\Controllers\Frontend\ReturnPolicyController;
use App\Http\Controllers\Frontend\SitemapController;
use App\Http\Controllers\Frontend\CustomerDashboardController;
use App\Http\Controllers\Frontend\CustomerGoogleAuthController;
use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Frontend\OrderTrackingCustomerController;
use App\Http\Controllers\Frontend\ShopController;
use App\Http\Controllers\Frontend\ShopDetailController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\WishlistController;
use App\Models\Order;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Customer Google login (prefixed with /customer)
|--------------------------------------------------------------------------
*/

Route::prefix('customer')->name('customer.')->group(function () {
    Route::middleware('guest:customer')->group(function () {
        // Google Login
        Route::post('google-login', [CustomerGoogleAuthController::class, 'handleGoogleLogin'])
            ->name('google.login');
    });
});

/*
|--------------------------------------------------------------------------
| Customer auth / account / cart / wishlist / checkout
|--------------------------------------------------------------------------
*/
Route::name('customer.')->group(function () {

    // Guest customer routes
    Route::middleware('guest:customer')->group(function () {
        // Login
        Route::get('login', [CustomerAuthController::class, 'showLoginForm'])
            ->name('login');

        Route::post('login', [CustomerAuthController::class, 'login'])
            ->name('login.submit');

        // Register
        Route::get('register', [CustomerAuthController::class, 'showRegisterForm'])
            ->name('register');

        Route::post('register', [CustomerAuthController::class, 'register'])
            ->name('register.submit');
    });

    // Authenticated customer routes
    Route::middleware('auth:customer')->group(function () {

        // Account / dashboard / profile / addresses / orders
        Route::prefix('account')->group(function () {
            Route::get('dashboard', [CustomerAuthController::class, 'dashboard'])
                ->name('dashboard');

            Route::get('orders', [CustomerDashboardController::class, 'OrderIndex'])
                ->name('order');

            Route::get('orders/{id}', [CustomerDashboardController::class, 'OrderShow'])
                ->name('orders.show');

            Route::get('addresses', [CustomerDashboardController::class, 'index'])
                ->name('addresses.index');

            // Store new address
            Route::post('addresses', [CustomerDashboardController::class, 'store'])
                ->name('addresses.store');

            // Update existing address
            Route::put('addresses/{id}', [CustomerDashboardController::class, 'update'])
                ->name('addresses.update');

            // Delete address
            Route::delete('addresses/{id}', [CustomerDashboardController::class, 'destroy'])
                ->name('addresses.destroy');

            // Set default address
            Route::post('addresses/{id}/set-default', [CustomerDashboardController::class, 'setDefault'])
                ->name('addresses.setDefault');

            // Account details
            Route::get('details', [ProfileController::class, 'edit'])
                ->name('profile.edit');

            Route::post('details', [ProfileController::class, 'update'])
                ->name('profile.update');
        });

        // Logout
        Route::post('logout', [CustomerAuthController::class, 'logout'])
            ->name('logout');

        // Cart
        Route::prefix('cart')->name('cart.')->group(function () {
            Route::get('/', [CartController::class, 'index'])->name('index');
            Route::post('add', [CartController::class, 'store'])->name('add');
            Route::get('count', [CartController::class, 'getCount'])->name('count');
            Route::get('items', [CartController::class, 'getItems'])->name('items');
            Route::put('update/{id}', [CartController::class, 'update'])->name('update');
            Route::delete('remove/{id}', [CartController::class, 'destroy'])->name('remove');
        });

        // Wishlist
        Route::prefix('wishlist')->name('wishlist.')->group(function () {
            Route::get('/', [WishlistController::class, 'index'])->name('index');
            Route::get('count', [WishlistController::class, 'getCount'])->name('count');
            Route::post('add', [WishlistController::class, 'store'])->name('add');
            Route::put('{id}', [WishlistController::class, 'update'])->name('update'); // if you implement
            Route::delete('{id}', [WishlistController::class, 'destroy'])->name('destroy');
            Route::delete('clear/all', [WishlistController::class, 'clear'])->name('clear'); // <– new
        });



        // Checkout
        Route::prefix('checkout')->name('checkout.')->group(function () {
            Route::get('/', [CheckoutController::class, 'index'])->name('checkout');
            Route::post('save-address', [CheckoutController::class, 'saveAddress'])->name('saveAddress');
            Route::post('apply-coupon', [CheckoutController::class, 'applyCoupon'])->name('applyCoupon');
            Route::post('create-order', [CheckoutController::class, 'createOrder'])->name('createOrder');
            Route::post('process-payment', [CheckoutController::class, 'processPayment'])->name('processPayment');
        });
    });
});
Route::post('/customer/ajax-login', [CustomerAuthController::class, 'ajaxLogin'])->name('customer.ajax.login');
/*
|--------------------------------------------------------------------------
| Order success page
|--------------------------------------------------------------------------
*/
Route::get('/order/success/{order}', function ($orderId) {
    $order = Order::with(['orderItems.product', 'orderItems.variant'])->findOrFail($orderId);
    return view('frontend.success', compact('order'));
})->name('order.success');

/*
|--------------------------------------------------------------------------
| Frontend public routes
|--------------------------------------------------------------------------
*/

// Homepage
Route::get('/', [HomeController::class, 'index'])->name('home');

// Shop
Route::get('shop', [ShopController::class, 'index'])->name('shop.index');
Route::get('shop/category/{categorySlug?}', [ShopController::class, 'category'])->name('shop.category');

// Static pages
Route::get('about', [AboutPageController::class, 'index'])->name('about');
Route::get('contact', [ContactController::class, 'index'])->name('contact');
Route::post('contact/store', [ContactController::class, 'store'])->name('contact.store');

// Frequently Asked Questions
Route::get('faq', [FaqController::class, 'index'])->name('faq');

// Returns & Replacements Policy
Route::get('return-policy', [ReturnPolicyController::class, 'index'])->name('return-policy');

// XML Sitemap (referenced from robots.txt)
Route::get('sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');

Route::get('order-tracking', [OrderTrackingCustomerController::class, 'index'])
    ->name('orderTracking.index');

// Route::get('blog/{slug}', [BlogController::class, 'show'])->name('blog.show');


// POST: handle form, then redirect to URL with ID
Route::post('order-tracking', [OrderTrackingCustomerController::class, 'process'])
    ->name('track-order.process');

// GET: show tracking details with ID in URL
Route::get('order-tracking/{trackid}', [OrderTrackingCustomerController::class, 'show'])
    ->name('orderTracking.show');

// Product details
Route::get('product/{productSlug}/{productVariant?}', [ShopDetailController::class, 'index'])
    ->name('shop.product');

// Search suggestions
Route::get('search/suggestions', [SearchController::class, 'suggestions'])->name('search.suggestions');


// Frontend Blog Routes
Route::prefix('blog')->name('blog.')->group(function () {

    // Blog listing page
    Route::get('/', [App\Http\Controllers\Frontend\BlogController::class, 'index'])
        ->name('index');

    // Blog search (must be before {slug} to avoid conflict)
    Route::get('/search', [App\Http\Controllers\Frontend\BlogController::class, 'search'])
        ->name('search');

    // Blog by category
    Route::get('/category/{category}', [App\Http\Controllers\Frontend\BlogController::class, 'category'])
        ->name('category');

    // Blog by tag
    Route::get('/tag/{slug}', [App\Http\Controllers\Frontend\BlogController::class, 'tag'])
        ->name('tag');

    // Single blog post (must be last to avoid conflicts)
    Route::get('/{slug}', [App\Http\Controllers\Frontend\BlogController::class, 'show'])
        ->name('show');

    // Store comment
    Route::post('/{id}/comment', [App\Http\Controllers\Frontend\BlogController::class, 'storeComment'])
        ->name('comment.store');

    // Like blog (optional)
    Route::post('/{id}/like', [App\Http\Controllers\Frontend\BlogController::class, 'like'])
        ->name('like');
});
