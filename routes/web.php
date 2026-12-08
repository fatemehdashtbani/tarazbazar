<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\StoreController as AdminStoreController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Seller\InvoiceController;
use App\Http\Controllers\Seller\ProductController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store']);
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
        Route::get('/dashboard', fn () => view('seller.dashboard'))->name('dashboard');
        Route::resource('products', ProductController::class);
        Route::resource('invoices', InvoiceController::class)->only(['index', 'create', 'store', 'show']);
    });

Route::middleware(['auth', 'role:customer'])
    ->get('/storefront', fn () => view('storefront'))
    ->name('storefront');
