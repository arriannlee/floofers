<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CrateController;
use App\Http\Controllers\AccountController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\AdminController;

// Homepage
Route::get('/', function () {
    return view('home');
});

Route::get('/shop', [ProductController::class, 'index'])
    ->name('products.index');
// Individual product pages
Route::get('/shop/{product:slug}', [ProductController::class, 'show'])
    ->name('products.show');

// Add to crate
Route::post('/crate', [CrateController::class, 'store'])
    ->name('crate.store');
Route::get('/crate', [CrateController::class, 'index'])
    ->name('crate.index');
Route::patch('/crate/{variant}', [CrateController::class, 'update'])
    ->name('crate.update');
Route::delete('/crate/{variant}', [CrateController::class, 'destroy'])
    ->name('crate.destroy');

/*
|--------------------------------------------------------------------------
| Customer Authentication
|--------------------------------------------------------------------------
*/

// Guest routes
Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.store');

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:6,1')
        ->name('login.store');
});

// Authenticated routes



Route::middleware('auth')->group(function () {

    Route::get('/account', [AccountController::class, 'index'])
        ->name('account.index');

    Route::get('/checkout', [CheckoutController::class, 'index'])
        ->name('checkout.index');

    Route::post('/checkout', [CheckoutController::class, 'store'])
        ->name('checkout.store');

    Route::get('/checkout/confirmation/{order}', [CheckoutController::class, 'confirmation'])
        ->name('checkout.confirmation');

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');
    Route::get('/admin', [AdminController::class, 'index'])
        ->name('admin.index');
    Route::get('/admin/orders/{order}', [AdminController::class, 'showOrder'])
        ->name('admin.orders.show');
    Route::patch(
        '/admin/orders/{order}/status',
        [AdminController::class, 'updateOrderStatus']
    )->name('admin.orders.status');

    Route::get('/admin/inventory', [AdminController::class, 'inventory'])
        ->name('admin.inventory');

    Route::patch('/admin/inventory/{variant}', [AdminController::class, 'updateStock'])
        ->name('admin.inventory.update');

    Route::get('/admin/products/create', [AdminController::class, 'createProduct'])
        ->name('admin.products.create');

    Route::post('/admin/products', [AdminController::class, 'storeProduct'])
        ->name('admin.products.store');
});
