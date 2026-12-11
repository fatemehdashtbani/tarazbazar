<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\StoreController as AdminStoreController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Seller\DashboardController as SellerDashboardController;
use App\Http\Controllers\Seller\InvoiceController;
use App\Http\Controllers\Seller\ProductController;
use App\Http\Controllers\Shop\CartController;
use App\Http\Controllers\Shop\CheckoutController;
use App\Http\Controllers\Shop\OrderHistoryController;
use App\Http\Controllers\Shop\StorefrontController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store']);
    Route::get('/register', [RegisterController::class, 'create'])->name('register');
    Route::post('/register', [RegisterController::class, 'store'])->name('register.store');

    Route::get('/forgot-password', [PasswordResetLinkController::class, 'create'])->name('password.request');
    Route::post('/forgot-password', [PasswordResetLinkController::class, 'store'])->name('password.email');
    Route::get('/reset-password/{token}', [NewPasswordController::class, 'create'])->name('password.reset');
    Route::post('/reset-password', [NewPasswordController::class, 'store'])->name('password.store');
});

Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
        Route::patch('/stores/{store}/status', [AdminStoreController::class, 'updateStatus'])->name('stores.status.update');
        Route::patch('/stores/{store}/plan', [AdminStoreController::class, 'updatePlan'])->name('stores.plan.update');
        Route::delete('/stores/{store}', [AdminStoreController::class, 'destroy'])->name('stores.destroy');
    });

Route::middleware(['auth', 'role:seller', 'store.active'])
    ->prefix('seller')
    ->name('seller.')
    ->group(function () {
        Route::get('/dashboard', [SellerDashboardController::class, 'index'])->name('dashboard');
        Route::patch('/products/{product}/visibility', [ProductController::class, 'updateVisibility'])->name('products.visibility.update');
        Route::resource('products', ProductController::class);
        Route::resource('invoices', InvoiceController::class)->only(['index', 'create', 'store', 'show']);
    });

Route::middleware('shop.public')
    ->prefix('shop/{store:slug}')
    ->name('shop.')
    ->group(function () {
        Route::get('/', [StorefrontController::class, 'show'])->name('show');

        Route::get('/cart', [CartController::class, 'show'])->name('cart.show');
        Route::post('/cart', [CartController::class, 'store'])->name('cart.store');
        Route::delete('/cart/{product}', [CartController::class, 'destroy'])->name('cart.destroy');

        Route::get('/checkout', [CheckoutController::class, 'create'])->name('checkout.create');
        Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');

        Route::get('/orders', [OrderHistoryController::class, 'index'])->name('orders.index');
    });

Route::middleware(['auth', 'role:customer'])
    ->get('/storefront', fn () => view('storefront'))
    ->name('storefront');
