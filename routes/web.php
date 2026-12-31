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
    ->name('crate.update')
    ->withTrashed();
Route::delete('/crate/{variant}', [CrateController::class, 'destroy'])
    ->name('crate.destroy')
    ->withTrashed();

/*
|--------------------------------------------------------------------------
| Customer Authentication
|--------------------------------------------------------------------------
*/
Route::view('/how-it-works', 'pages.how-it-works')
    ->name('how-it-works');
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
    // Admin routes
    Route::get('/admin', [AdminController::class, 'index'])
        ->name('admin.index');

    // Order management routes
    Route::get('/admin/orders/{order}', [AdminController::class, 'showOrder'])
        ->name('admin.orders.show');
    Route::patch(
        '/admin/orders/{order}/status',
        [AdminController::class, 'updateOrderStatus']
    )->name('admin.orders.status');
    //
    Route::get('/admin/inventory', [AdminController::class, 'inventory'])
        ->name('admin.inventory');
    //
    Route::patch('/admin/inventory/{variant}', [AdminController::class, 'updateStock'])
        ->name('admin.inventory.update');
    // Product management routes
    Route::get('/admin/products/create', [AdminController::class, 'createProduct'])
        ->name('admin.products.create');
    // Save a new product
    Route::post('/admin/products', [AdminController::class, 'storeProduct'])
        ->name('admin.products.store');
    // Display the Edit Product form
    Route::get('/admin/products/{product}/edit', [AdminController::class, 'editProduct'])
        ->name('admin.products.edit');
    // Save changes to an existing product
    Route::patch('/admin/products/{product}', [AdminController::class, 'updateProduct'])
        ->name('admin.products.update');
    // Display the Manage Product page
    Route::get('/admin/products/{product}', [AdminController::class, 'manageProduct'])
        ->name('admin.products.show');
    // Display the Edit Variant form
    Route::get('/admin/variants/{variant}/edit', [AdminController::class, 'editVariant'])
        ->name('admin.variants.edit');
    Route::patch('/admin/variants/{variant}', [AdminController::class, 'updateVariant'])
        ->name('admin.variants.update');
    Route::get('/admin/products/{product}/variants/create', [AdminController::class, 'createVariant'])
        ->name('admin.variants.create');
    Route::post('/admin/products/{product}/variants', [AdminController::class, 'storeVariant'])
        ->name('admin.variants.store');

    Route::patch('/admin/variants/{variant}/toggle-status', [AdminController::class, 'toggleVariantStatus'])
        ->name('admin.variants.toggle-status');

    Route::patch('/admin/products/{product}/toggle-status', [AdminController::class, 'toggleProductStatus'])
        ->name('admin.products.toggle-status');
    Route::delete('/admin/variants/{variant}', [AdminController::class, 'destroyVariant'])
        ->name('admin.variants.destroy');
    Route::delete('/admin/products/{product}', [AdminController::class, 'destroyProduct'])
        ->name('admin.products.destroy');
    Route::get('/admin/orders', [AdminController::class, 'orders'])
        ->name('admin.orders.index');
});
