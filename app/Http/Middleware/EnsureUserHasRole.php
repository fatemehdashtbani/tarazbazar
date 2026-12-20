<?php

namespace App\Http\Middleware;

use App\Enums\UserRole;
use App\Support\AccessDeniedLogger;
use App\Support\AdminStoreAccess;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserHasRole
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if ($user === null) {
            AccessDeniedLogger::record($request);
            abort(403);
        }

        if ($user->isSuspended()) {
            AccessDeniedLogger::record($request, $user);
            abort(403, 'حساب کاربری شما تعلیق شده است.');
        }

        if (in_array($user->role->value, $roles, true)) {
            return $next($request);
        }

        if ($user->role === UserRole::Admin && AdminStoreAccess::activeStore($request) !== null) {
            return $next($request);
        }

        AccessDeniedLogger::record($request, $user);
        abort(403);
    }
}
