<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LoginController;



Route::get('/', [HomeController::class, 'index'])
    ->name('home');

Route::get('/shopsphere',[HomeController::class,'index']);

Route::get('/products/{product}', [HomeController::class, 'show'])
    ->name('products.show');


// Seller Routes
Route::prefix('seller')
    ->name('seller.')
    ->middleware(['auth', 'role:seller'])
    ->group(function () {

        Route::resource('products', ProductController::class)
            ->except(['update', 'destroy']);
        
        Route::put('/products/{product}', [
            ProductController::class, 'update'
        ])->name('products.update')
          ->middleware('can:update,product');

        Route::delete('/products/{product}', [
            ProductController::class, 'destroy'
        ])->name('products.destroy')
          ->middleware('can:delete,product');
    });


// Admin Routes
Route::prefix('admin')->name('admin.')->group(function () {

    Route::resource('categories', CategoryController::class);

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

// Seller Dashboard
Route::view('/seller/dashboard', 'dashboard.seller')
    ->middleware(['auth', 'role:seller'])
    ->name('seller.dashboard');

// Admin Dashboard
Route::view('/admin/dashboard', 'dashboard.admin')
    ->middleware(['auth', 'role:admin'])
    ->name('admin.dashboard');

