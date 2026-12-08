<?php

namespace App\Http\Middleware;

use App\Enums\StoreStatus;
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
        if ($request->user()?->store?->status === StoreStatus::Suspended) {
            abort(403, 'This store has been suspended.');
        }

        return $next($request);
    }
}
