<?php

use App\Http\Middleware\EnsureAdminPermission;
use App\Http\Middleware\EnsurePasswordIsChanged;
use App\Http\Middleware\EnsureStoreIsActive;
use App\Http\Middleware\EnsureStoreIsPublic;
use App\Http\Middleware\EnsureStorePermission;
use App\Http\Middleware\EnsureSuperAdmin;
use App\Http\Middleware\EnsureUserHasRole;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'role' => EnsureUserHasRole::class,
            'store.active' => EnsureStoreIsActive::class,
            'store.permission' => EnsureStorePermission::class,
            'shop.public' => EnsureStoreIsPublic::class,
            'account.active' => EnsurePasswordIsChanged::class,
            'admin.permission' => EnsureAdminPermission::class,
            'admin.super' => EnsureSuperAdmin::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
