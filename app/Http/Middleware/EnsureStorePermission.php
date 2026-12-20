<?php

namespace App\Http\Middleware;

use App\Enums\StorePermission;
use App\Support\AccessDeniedLogger;
use App\Support\AdminStoreAccess;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureStorePermission
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, string $permission): Response
    {
        $user = $request->user();
        $impersonatedStore = AdminStoreAccess::activeStore($request);
        $store = $impersonatedStore ?? $user?->store;
        $permission = StorePermission::tryFrom($permission);

        if ($user === null || $store === null || $permission === null) {
            AccessDeniedLogger::record($request, $user);
            abort(403);
        }

        if ($impersonatedStore !== null || $user->canDoInStore($store, $permission)) {
            return $next($request);
        }

        AccessDeniedLogger::record($request, $user);
        abort(403);
    }
}
