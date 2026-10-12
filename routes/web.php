<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\BrandLogoController;
use App\Http\Controllers\Admin\BlogController;
use App\Http\Controllers\HeroBannerController;
use App\Http\Controllers\TextSliderController;
use App\Http\Controllers\HeroSectionController;
use App\Http\Controllers\LandingPageController;
use App\Http\Controllers\OrderTrackingController;
use App\Http\Controllers\FeatureSectionController;
use App\Http\Controllers\Frontend\ContactController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Admin Authentication Routes (No middleware - public access for login)
Route::prefix('admin')->group(function () {
    Auth::routes([
        'register' => false,
        'reset'    => false,
        'verify'   => false,
    ]);
});

// Protected Admin Routes (Requires Authentication)
Route::prefix('admin')->middleware(['auth'])->name('admin.')->group(function () {

    // Admin Home/Dashboard
    Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

    // Blog CRUD Routes
    Route::resource('blogs', BlogController::class);

    // Additional Blog Routes
    Route::post('blogs/{id}/toggle-publish', [BlogController::class, 'togglePublish'])
        ->name('blogs.toggle-publish');

    Route::post('blogs/bulk-action', [BlogController::class, 'bulkAction'])
        ->name('blogs.bulk-action');

    // Categories & Products
    Route::resource('categories', CategoryController::class);
    Route::resource('products', ProductController::class);

    // Orders Management
    Route::prefix('orders')->name('orders.')->group(function () {
        Route::get('/', [OrderController::class, 'index'])->name('index');
        Route::get('/{id}', [OrderController::class, 'show'])->name('show');
        Route::put('/{id}/status', [OrderController::class, 'updateStatus'])->name('update-status');
        Route::put('/{id}/payment-status', [OrderController::class, 'updatePaymentStatus'])->name('update-payment-status');
        Route::get('/export/orders', [OrderController::class, 'export'])->name('export');
        Route::get('/{id}/invoice', [OrderController::class, 'invoice'])->name('invoice');
    });

    // Customers Management
    Route::prefix('customers')->name('customers.')->group(function () {
        Route::get('/', [CustomerController::class, 'index'])->name('index');
        Route::get('/export', [CustomerController::class, 'export'])->name('export');
        Route::put('/{id}/status', [CustomerController::class, 'updateStatus'])->name('updateStatus');
        Route::put('/{id}/ban', [CustomerController::class, 'banCustomer'])->name('ban');
        Route::get('/{id}', [CustomerController::class, 'show'])->name('show');
    });

    // Landing Page
    Route::resource('landing-page', LandingPageController::class);

    // Text Sliders
    Route::resource('text-sliders', TextSliderController::class);
    Route::post('text-sliders/update-sort', [TextSliderController::class, 'updateSort'])->name('text-sliders.update-sort');
    Route::put('text-sliders/{id}/status', [TextSliderController::class, 'updateStatus'])->name('text-sliders.update-status');

    // Hero Section
    Route::resource('hero-section', HeroSectionController::class);
    Route::put('hero-section/{id}/status', [HeroSectionController::class, 'updateStatus'])->name('hero-section.update-status');
    Route::post('hero-section/update-sort', [HeroSectionController::class, 'updateSort'])->name('hero-section.update-sort');

    // Hero Banners
    Route::resource('hero-banners', HeroBannerController::class);
    Route::post('hero-banners/update-sort', [HeroBannerController::class, 'updateSort'])->name('hero-banners.update-sort');
    Route::put('hero-banners/{id}/status', [HeroBannerController::class, 'updateStatus'])->name('hero-banners.update-status');

    // Feature Section
    Route::prefix('feature-section')->name('feature-section.')->group(function () {
        Route::get('/', [FeatureSectionController::class, 'index'])->name('index');
        Route::get('/create', [FeatureSectionController::class, 'create'])->name('create');
        Route::post('/', [FeatureSectionController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [FeatureSectionController::class, 'edit'])->name('edit');
        Route::put('/{id}', [FeatureSectionController::class, 'update'])->name('update');
        Route::delete('/{id}', [FeatureSectionController::class, 'destroy'])->name('destroy');

        // AJAX Routes
        Route::post('/update-sort', [FeatureSectionController::class, 'updateSort'])->name('update-sort');
        Route::put('/{id}/update-status', [FeatureSectionController::class, 'updateStatus'])->name('update-status');
    });

    // Brand Logos
    Route::resource('brand-logos', BrandLogoController::class);
    Route::put('brand-logos/{brand}/update-status', [BrandLogoController::class, 'updateStatus'])->name('brand-logos.update-status');
    Route::post('/update-sort', [BrandLogoController::class, 'updateSort'])->name('update-sort');
    Route::patch('/{brand}/update-status', [BrandLogoController::class, 'updateStatus'])->name('update-status');

    // Contact Messages
    Route::get('/contact-message', [ContactController::class, 'adminIndex'])->name('contact.index');

    // Order Tracking
    Route::prefix('order-tracking')->name('order-tracking.')->group(function () {
        Route::get('/', [OrderTrackingController::class, 'index'])->name('index');
        Route::get('/create', [OrderTrackingController::class, 'create'])->name('create');
        Route::post('/', [OrderTrackingController::class, 'store'])->name('store');
        Route::get('/{orderTracking}/edit', [OrderTrackingController::class, 'edit'])->name('edit');
        Route::put('/{orderTracking}', [OrderTrackingController::class, 'update'])->name('update');
        Route::delete('/{orderTracking}', [OrderTrackingController::class, 'destroy'])->name('destroy');
    });
});
