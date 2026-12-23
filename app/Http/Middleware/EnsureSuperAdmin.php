<?php

namespace App\Http\Middleware;

use App\Enums\UserRole;
use App\Support\AccessDeniedLogger;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureSuperAdmin
{
    /**
     * Allow only the main admin account with full access.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user === null || $user->role !== UserRole::Admin || ! $user->isSuperAdmin()) {
            AccessDeniedLogger::record($request, $user);
            abort(403);
        }

        return $next($request);
    }
}
