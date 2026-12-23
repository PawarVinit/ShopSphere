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



Route::get('/', [HomeController::class, 'index'])
    ->name('home');

Route::get('/shopsphere',[HomeController::class,'index']);

Route::get('/products/{product}', [HomeController::class, 'show'])
    ->name('products.show');

// Cart Routes
Route::post('/cart/add/{product}', [CartController::class, 'addToCart'])
    ->middleware('auth')
    ->name('cart.add');

// Update Cart Route
Route::put('/cart/update/{cart}', [CartController::class, 'update'])
    ->middleware('auth')
    ->name('cart.update');

Route::get('/cart', [CartController::class, 'index'])
    ->middleware('auth')
    ->name('cart.index');

// Remove Cart Route
Route::delete('/cart/remove/{cart}', [CartController::class, 'destroy'])
    ->middleware('auth')
    ->name('cart.destroy');

// Seller Routes
Route::prefix('seller')
    ->name('seller.')
    ->middleware(['auth', 'role:seller', 'seller.approved'])
    ->group(function () {

        Route::resource('products', ProductController::class)
            ->except(['update', 'destroy']);

        Route::get('/orders', [SellerOrderController::class, 'index'])
            ->name('orders.index');
        
        Route::put('/products/{product}', [
            ProductController::class, 'update'
        ])->name('products.update')
          ->middleware('can:update,product');

        Route::delete('/products/{product}', [
            ProductController::class, 'destroy'
        ])->name('products.destroy')
          ->middleware('can:delete,product');

        Route::put('/orders/items/{item}/status', [
             SellerOrderController::class,
            'updateItemStatus'
            ])->name('orders.items.updateStatus');
    });


Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'role:admin'])
    ->group(function () {

        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');

        Route::resource('categories', CategoryController::class);

        Route::get('/orders', [AdminOrderController::class, 'index'])
            ->name('orders.index');

        Route::put('/orders/{order}/status', [AdminOrderController::class, 'updateStatus'])
            ->name('orders.updateStatus');

        Route::get('/sellers', [SellerController::class, 'index'])
            ->name('sellers.index');

        Route::put('/sellers/{seller}/status', [SellerController::class, 'updateStatus'])
            ->name('sellers.updateStatus');

        Route::get('/products', [AdminProductController::class, 'index'])
            ->name('products.index');

        Route::put('/products/{product}/status', [AdminProductController::class,'updateStatus'])
            ->name('products.updateStatus');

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

// Customer Dashboard
Route::view('/customer/dashboard', 'dashboard.customer')
    ->middleware(['auth', 'role:customer'])
    ->name('customer.dashboard');

Route::get('/seller/dashboard', [SellerDashboardController::class, 'index'])
    ->middleware(['auth', 'role:seller', 'seller.approved'])
    ->name('seller.dashboard');

// Checkout Route
Route::get('/checkout', [OrderController::class, 'checkout'])
    ->middleware('auth')    
    ->name('checkout');

    // Customer Order History Route
Route::get('/my-orders', [OrderController::class, 'myOrders'])
    ->middleware('auth')
    ->name('orders.index');

    // Customer Order Details Route
Route::get('/my-orders/{order}', [OrderController::class, 'show'])
    ->middleware('auth')
    ->name('orders.show');

    // Place Order Route
Route::post('/checkout/place-order', [OrderController::class, 'placeOrder'])
    ->middleware('auth')
    ->name('checkout.place');

    
