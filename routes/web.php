<?php

use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\Admin\AuditLogController as AdminAuditLogController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\NotificationController as AdminNotificationController;
use App\Http\Controllers\Admin\PlanController as AdminPlanController;
use App\Http\Controllers\Admin\ProfileController as AdminProfileController;
use App\Http\Controllers\Admin\ReportController as AdminReportController;
use App\Http\Controllers\Admin\StoreController as AdminStoreController;
use App\Http\Controllers\Admin\SupportTicketController as AdminSupportTicketController;
use App\Http\Controllers\Admin\SystemController as AdminSystemController;
use App\Http\Controllers\Admin\TestimonialController as AdminTestimonialController;
use App\Http\Controllers\Admin\TwoFactorController as AdminTwoFactorController;
use App\Http\Controllers\Auth\AccountPasswordController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\TwoFactorChallengeController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\Seller\DashboardController as SellerDashboardController;
use App\Http\Controllers\Seller\InvoiceController;
use App\Http\Controllers\Seller\ProductController;
use App\Http\Controllers\Seller\TeamController;
use App\Http\Controllers\Seller\UpgradeController;
use App\Http\Controllers\Shop\CartController;
use App\Http\Controllers\Shop\CheckoutController;
use App\Http\Controllers\Shop\OrderHistoryController;
use App\Http\Controllers\Shop\StorefrontController;
use App\Http\Controllers\SupportTicketController;
use App\Http\Controllers\TestimonialController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'home'])->name('welcome');

Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/pages/about', [PageController::class, 'about'])->name('pages.about');
Route::get('/home/about', [PageController::class, 'about'])->name('home.about');

Route::get('/features', [PageController::class, 'features'])->name('features');
Route::get('/pages/features', [PageController::class, 'features'])->name('pages.features');
Route::get('/home/features', [PageController::class, 'features'])->name('home.features');

Route::get('/support', [PageController::class, 'support'])->name('support');
Route::post('/support', [SupportTicketController::class, 'store'])->name('support.store');
Route::get('/support/track', [SupportTicketController::class, 'track'])->name('support.track');
Route::get('/support/track/attachment/{attachment}', [SupportTicketController::class, 'downloadAttachment'])->name('support.track.attachment');

Route::get('/plans', [PageController::class, 'plans'])->name('plans');

Route::get('/faq', [PageController::class, 'faq'])->name('faq');

Route::get('/testimonials', [PageController::class, 'testimonials'])->name('testimonials');
Route::post('/testimonials', [TestimonialController::class, 'store'])->name('testimonials.store');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store']);
    Route::get('/two-factor-challenge', [TwoFactorChallengeController::class, 'create'])->name('two-factor.challenge');
    Route::post('/two-factor-challenge', [TwoFactorChallengeController::class, 'store'])->name('two-factor.challenge.verify');
    Route::get('/register', [RegisterController::class, 'create'])->name('register');
    Route::post('/register', [RegisterController::class, 'store'])->name('register.store');

    Route::get('/register/customer', [RegisterController::class, 'createCustomer'])->name('register.customer');
    Route::post('/register/customer', [RegisterController::class, 'storeCustomer'])->name('register.customer.store');

    Route::get('/forgot-password', [PasswordResetLinkController::class, 'create'])->name('password.request');
    Route::post('/forgot-password', [PasswordResetLinkController::class, 'store'])->name('password.email');
    Route::get('/reset-password/{token}', [NewPasswordController::class, 'create'])->name('password.reset');
    Route::post('/reset-password', [NewPasswordController::class, 'store'])->name('password.store');
});

Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/account/password', [AccountPasswordController::class, 'edit'])->name('password.change.edit');
    Route::put('/account/password', [AccountPasswordController::class, 'update'])->name('password.change.update');
});

Route::middleware(['auth', 'account.active', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
        // Register export before show, so `/stores/export` is not read as a store id.
        Route::middleware('admin.permission:stores')->group(function () {
            Route::get('/stores/export', [AdminStoreController::class, 'export'])->name('stores.export');
            Route::post('/stores/leave', [AdminStoreController::class, 'leave'])->name('stores.leave');
            Route::get('/stores/{store}', [AdminStoreController::class, 'show'])->name('stores.show');
            Route::patch('/stores/{store}/status', [AdminStoreController::class, 'updateStatus'])->name('stores.status.update');
            Route::patch('/stores/{store}/plan', [AdminStoreController::class, 'updatePlan'])->name('stores.plan.update');
            Route::patch('/stores/{store}/slug', [AdminStoreController::class, 'updateSlug'])->name('stores.slug.update');
            Route::post('/stores/{store}/enter', [AdminStoreController::class, 'enter'])->name('stores.enter');
            Route::patch('/stores/{store}/members/{membership}/suspend', [AdminStoreController::class, 'toggleMemberSuspension'])->name('stores.members.suspend');
            Route::patch('/stores/{store}/members/{membership}/force-password', [AdminStoreController::class, 'forcePasswordChange'])->name('stores.members.force-password');
            Route::delete('/stores/{store}', [AdminStoreController::class, 'destroy'])->name('stores.destroy');
        });

        Route::middleware('admin.permission:testimonials')->group(function () {
            Route::get('/testimonials', [AdminTestimonialController::class, 'index'])->name('testimonials.index');
            Route::patch('/testimonials/{testimonial}/approve', [AdminTestimonialController::class, 'approve'])->name('testimonials.approve');
            Route::patch('/testimonials/{testimonial}/reject', [AdminTestimonialController::class, 'reject'])->name('testimonials.reject');
        });

        Route::middleware('admin.permission:support')->group(function () {
            Route::get('/support-tickets/export', [AdminSupportTicketController::class, 'export'])->name('support-tickets.export');
            Route::get('/support-tickets/{ticket}/attachments/{attachment}', [AdminSupportTicketController::class, 'downloadAttachment'])->name('support-tickets.attachments.download');
            Route::get('/support-tickets', [AdminSupportTicketController::class, 'index'])->name('support-tickets.index');
            Route::get('/support-tickets/{ticket}', [AdminSupportTicketController::class, 'show'])->name('support-tickets.show');
            Route::patch('/support-tickets/{ticket}', [AdminSupportTicketController::class, 'update'])->name('support-tickets.update');
        });

        Route::middleware('admin.permission:audit_logs')->group(function () {
            Route::get('/audit-logs', [AdminAuditLogController::class, 'index'])->name('audit-logs.index');
        });

        Route::middleware('admin.permission:reports')->group(function () {
            Route::get('/reports', [AdminReportController::class, 'index'])->name('reports.index');
            Route::get('/reports/export', [AdminReportController::class, 'export'])->name('reports.export');
        });

        Route::middleware('admin.permission:notifications')->group(function () {
            Route::get('/notifications', [AdminNotificationController::class, 'index'])->name('notifications.index');
        });

        Route::middleware('admin.permission:plans')->group(function () {
            Route::get('/plans', [AdminPlanController::class, 'index'])->name('plans.index');
            Route::put('/plans', [AdminPlanController::class, 'updateSettings'])->name('plans.update');
            Route::put('/plans/payment-gateway', [AdminPlanController::class, 'updatePaymentGateway'])->name('plans.payment-gateway.update');
            Route::post('/plans/trial', [AdminPlanController::class, 'activateTrial'])->name('plans.trial');
            Route::get('/plans/payments/export', [AdminPlanController::class, 'exportPayments'])->name('plans.payments.export');
            Route::post('/plans/coupons', [AdminPlanController::class, 'storeCoupon'])->name('plans.coupons.store');
            Route::get('/plans/coupons/{coupon}/edit', [AdminPlanController::class, 'editCoupon'])->name('plans.coupons.edit');
            Route::put('/plans/coupons/{coupon}', [AdminPlanController::class, 'updateCoupon'])->name('plans.coupons.update');
            Route::delete('/plans/coupons/{coupon}', [AdminPlanController::class, 'destroyCoupon'])->name('plans.coupons.destroy');
            Route::patch('/plans/coupons/{coupon}/toggle', [AdminPlanController::class, 'toggleCoupon'])->name('plans.coupons.toggle');
        });

        Route::middleware('admin.permission:system')->group(function () {
            Route::get('/system', [AdminSystemController::class, 'index'])->name('system.index');
            Route::post('/system/cache-clear', [AdminSystemController::class, 'clearCache'])->name('system.cache-clear');
            Route::post('/system/backup', [AdminSystemController::class, 'backup'])->name('system.backup');
        });

        Route::get('/profile', [AdminProfileController::class, 'show'])->name('profile.show');
        Route::put('/profile', [AdminProfileController::class, 'update'])->name('profile.update');

        Route::get('/two-factor', [AdminTwoFactorController::class, 'show'])->name('two-factor.show');
        Route::post('/two-factor/enable', [AdminTwoFactorController::class, 'enable'])->name('two-factor.enable');
        Route::post('/two-factor/confirm', [AdminTwoFactorController::class, 'confirm'])->name('two-factor.confirm');
        Route::post('/two-factor/disable', [AdminTwoFactorController::class, 'disable'])->name('two-factor.disable');

        Route::middleware('admin.super')->group(function () {
            Route::get('/admins', [AdminUserController::class, 'index'])->name('admins.index');
            Route::post('/admins', [AdminUserController::class, 'store'])->name('admins.store');
            Route::get('/admins/{admin}', [AdminUserController::class, 'show'])->name('admins.show');
            Route::get('/admins/{admin}/edit', [AdminUserController::class, 'edit'])->name('admins.edit');
            Route::put('/admins/{admin}', [AdminUserController::class, 'update'])->name('admins.update');
            Route::put('/admins/{admin}/password', [AdminUserController::class, 'resetPassword'])->name('admins.password.update');
            Route::delete('/admins/{admin}', [AdminUserController::class, 'destroy'])->name('admins.destroy');
        });
    });

Route::middleware(['auth', 'account.active', 'role:seller', 'store.active'])
    ->prefix('seller')
    ->name('seller.')
    ->group(function () {
        Route::get('/dashboard', [SellerDashboardController::class, 'index'])->name('dashboard');
        Route::get('/upgrade', [UpgradeController::class, 'index'])->name('upgrade.index');
        Route::post('/upgrade', [UpgradeController::class, 'checkout'])->name('upgrade.checkout');
        Route::get('/upgrade/callback', [UpgradeController::class, 'callback'])->name('upgrade.callback');

        Route::middleware('store.permission:members.view')->group(function () {
            Route::get('/team', [TeamController::class, 'index'])->name('team.index');
        });

        Route::middleware('store.permission:members.manage')->group(function () {
            Route::post('/team', [TeamController::class, 'store'])->name('team.store');
            Route::patch('/team/{membership}', [TeamController::class, 'update'])->name('team.update');
            Route::delete('/team/{membership}', [TeamController::class, 'destroy'])->name('team.destroy');
        });

        // Register create before show, so `/products/create` is not read as a product id.
        Route::middleware('store.permission:products.create')->group(function () {
            Route::resource('products', ProductController::class)->only(['create', 'store']);
        });

        Route::middleware('store.permission:products.view')->group(function () {
            Route::resource('products', ProductController::class)->only(['index', 'show']);
        });

        Route::middleware('store.permission:products.update')->group(function () {
            Route::resource('products', ProductController::class)->only(['edit', 'update']);
            Route::patch('/products/{product}/visibility', [ProductController::class, 'updateVisibility'])->name('products.visibility.update');
        });

        Route::delete('/products/{product}', [ProductController::class, 'destroy'])
            ->middleware('store.permission:products.delete')
            ->name('products.destroy');

        // Register create before show, so `/invoices/create` is not read as an invoice id.
        Route::middleware('store.permission:accounting.post')->group(function () {
            Route::resource('invoices', InvoiceController::class)->only(['create', 'store']);
        });

        Route::middleware('store.permission:accounting.view')->group(function () {
            Route::resource('invoices', InvoiceController::class)->only(['index', 'show']);
        });
    });

Route::middleware(['auth', 'account.active', 'role:customer'])
    ->get('/storefront', fn () => view('storefront'))
    ->name('storefront');

/**
 * Public storefront routes. The store slug is the first URL segment (SRS URL-002).
 * This group must stay last, so all fixed routes above match first.
 */
Route::middleware('shop.public')
    ->name('shop.')
    ->group(function () {
        Route::get('/{store:slug}', [StorefrontController::class, 'show'])->name('show');

        Route::get('/{store:slug}/cart', [CartController::class, 'show'])->name('cart.show');
        Route::post('/{store:slug}/cart', [CartController::class, 'store'])->name('cart.store');
        Route::delete('/{store:slug}/cart/{product}', [CartController::class, 'destroy'])->name('cart.destroy');

        Route::get('/{store:slug}/checkout', [CheckoutController::class, 'create'])->name('checkout.create');
        Route::post('/{store:slug}/checkout', [CheckoutController::class, 'store'])->name('checkout.store');

        Route::get('/{store:slug}/orders', [OrderHistoryController::class, 'index'])->name('orders.index');
    });
