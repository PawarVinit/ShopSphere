<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Seller\DashboardController as SellerDashboardController;
use App\Http\Controllers\Seller\OrderController as SellerOrderController;
use App\Http\Controllers\Admin\SellerController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\ReviewController as AdminReviewController;
use App\Http\Controllers\Seller\ProfileController;
use App\Http\Controllers\StorefrontController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\WishlistController;
use App\Http\Controllers\Admin\SalesReportController;
use App\Http\Controllers\Customer\DashboardController as CustomerDashboardController;




// Home Routes
Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/shopsphere', [HomeController::class, 'index']);

// Product Details
Route::get('/products/{product}', [HomeController::class, 'show'])
    ->name('products.show');

// Public Seller Storefront
Route::get('/store/{sellerProfile}', [
    StorefrontController::class,
    'show'
])->name('storefront.show');

// Cart Routes
Route::post('/cart/add/{product}', [CartController::class, 'addToCart'])
    ->middleware('auth')
    ->name('cart.add');

Route::put('/cart/update/{cart}', [CartController::class, 'update'])
    ->middleware('auth')
    ->name('cart.update');

Route::get('/cart', [CartController::class, 'index'])
    ->middleware('auth')
    ->name('cart.index');

Route::delete('/cart/remove/{cart}', [CartController::class, 'destroy'])
    ->middleware('auth')
    ->name('cart.destroy');

// Seller Routes
Route::prefix('seller')
    ->name('seller.')
    ->middleware(['auth', 'role:seller', 'seller.approved'])
    ->group(function () {

        Route::put('/products/bulk-status', [
            ProductController::class,
            'bulkUpdateStatus'
        ])->name('products.bulkStatus');

        // Bulk Product Status Update
        Route::put('/products/bulk-status', [
            ProductController::class,
            'bulkUpdateStatus'
        ])->name('products.bulkStatus');

        Route::resource('products', ProductController::class)
            ->except(['update', 'destroy']);

        Route::get('/orders', [SellerOrderController::class, 'index'])
            ->name('orders.index');

        Route::put('/products/{product}', [
            ProductController::class,
            'update'
        ])->name('products.update')
            ->middleware('can:update,product');

        Route::delete('/products/{product}', [
            ProductController::class,
            'destroy'
        ])->name('products.destroy')
            ->middleware('can:delete,product');

        Route::put('/orders/items/{item}/status', [
            SellerOrderController::class,
            'updateItemStatus'
        ])->name('orders.items.updateStatus');

        // Seller Profile Routes
        Route::get('/profile', [ProfileController::class, 'edit'])
            ->name('profile.edit');

        Route::put('/profile', [ProfileController::class, 'update'])
            ->name('profile.update');

        Route::get('/sales-report/export', [
            \App\Http\Controllers\Seller\DashboardController::class,
            'exportSalesReport'
        ])->name('salesReport.export');
    });

// Admin Routes
Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'role:admin'])
    ->group(function () {

        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');

        Route::get('/sales-reports', [SalesReportController::class, 'index'])
            ->name('sales-reports.index');

        Route::resource('categories', CategoryController::class);

        Route::put('/categories/{category}/status', [
            CategoryController::class,
            'updateStatus'
        ])->name('categories.updateStatus');

        Route::get('/orders', [AdminOrderController::class, 'index'])
            ->name('orders.index');

        Route::get('/orders/{order}', [AdminOrderController::class, 'show'])
            ->name('orders.show');

        Route::put('/orders/{order}/status', [AdminOrderController::class, 'updateStatus'])
            ->name('orders.updateStatus');

        Route::post('/orders/{order}/cancel', [AdminOrderController::class, 'cancel'])
            ->name('orders.cancel');


        Route::get('/sellers', [SellerController::class, 'index'])
            ->name('sellers.index');

        Route::put('/sellers/{seller}/status', [
            SellerController::class,
            'updateStatus'
        ])->name('sellers.updateStatus');

        Route::get('/products', [AdminProductController::class, 'index'])
            ->name('products.index');

        // Admin Review Management
        Route::get('/reviews', [AdminReviewController::class, 'index'])
            ->name('reviews.index');

        Route::delete('/reviews/{review}', [AdminReviewController::class, 'destroy'])
            ->name('reviews.destroy');

        Route::put('/products/{product}/status', [
            AdminProductController::class,
            'updateStatus'
        ])->name('products.updateStatus');

        Route::put('/products/{product}/approval', [
            AdminProductController::class,
            'updateApprovalStatus'
        ])->name('products.updateApprovalStatus');
    });

// Registration Routes
Route::get('/register', [RegisterController::class, 'showRegistrationForm'])
    ->name('register');

Route::post('/register', [RegisterController::class, 'register'])
    ->name('register.store');

// Login Routes
Route::get('/login', [LoginController::class, 'showLoginForm'])
    ->name('login');

Route::post('/login', [LoginController::class, 'login'])
    ->name('login.store');

Route::post('/logout', [LoginController::class, 'logout'])
    ->name('logout');

Route::get('/customer/dashboard', [
    CustomerDashboardController::class,
    'index'
])->middleware(['auth', 'role:customer'])
    ->name('customer.dashboard');

// Seller Dashboard
Route::get('/seller/dashboard', [
    SellerDashboardController::class,
    'index'
])->middleware(['auth', 'role:seller', 'seller.approved'])
    ->name('seller.dashboard');

// Checkout
Route::get('/checkout', [OrderController::class, 'checkout'])
    ->middleware('auth')
    ->name('checkout');

// Customer Order History
Route::get('/my-orders', [OrderController::class, 'myOrders'])
    ->middleware('auth')
    ->name('orders.index');

// Customer Order Details
Route::get('/my-orders/{order}', [OrderController::class, 'show'])
    ->middleware('auth')
    ->name('orders.show');

Route::post('/orders/{order}/cancel', [OrderController::class, 'cancel'])
    ->name('orders.cancel');

// Customer Reviews
Route::middleware('auth')->group(function () {

    Route::post('/products/{product}/reviews', [
        ReviewController::class,
        'store'
    ])->name('reviews.store');

});

// Customer Wishlist
Route::middleware(['auth', 'role:customer'])->group(function () {

    Route::get('/wishlist', [WishlistController::class, 'index'])
        ->name('wishlist.index');

    Route::post('/wishlist/{product}', [WishlistController::class, 'store'])
        ->name('wishlist.store');

    Route::delete('/wishlist/{wishlist}', [WishlistController::class, 'destroy'])
        ->name('wishlist.destroy');

});

// Place Order
Route::post('/checkout/place-order', [OrderController::class, 'placeOrder'])
    ->middleware('auth')
    ->name('checkout.place');
