<?php

namespace App\Http\Middleware;

use App\Enums\StoreStatus;
use App\Support\AccessDeniedLogger;
use App\Support\AdminStoreAccess;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureStoreIsActive
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $store = AdminStoreAccess::activeStore($request) ?? $request->user()?->store;

        if ($store?->status === StoreStatus::Suspended) {
            AccessDeniedLogger::record($request, $request->user());
            abort(403, 'فروشگاه شما تعلیق شده است.');
        }

        return $next($request);
    }
}
