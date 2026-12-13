<?php

namespace App\Http\Middleware;

use App\Enums\StorePermission;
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
        $store = $user?->store;
        $permission = StorePermission::tryFrom($permission);

        if ($user === null || $store === null || $permission === null || ! $user->canDoInStore($store, $permission)) {
            abort(403);
        }

        return $next($request);
    }
}
