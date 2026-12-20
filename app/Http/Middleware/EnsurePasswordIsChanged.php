<?php

namespace App\Http\Middleware;

use App\Support\AccessDeniedLogger;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsurePasswordIsChanged
{
    /**
     * Block suspended accounts and force a new password when the admin requested it.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user === null) {
            return $next($request);
        }

        if ($user->isSuspended()) {
            AccessDeniedLogger::record($request, $user);
            abort(403, 'حساب کاربری شما تعلیق شده است.');
        }

        if ($user->mustChangePassword()
            && ! $request->routeIs('password.change.*')
            && ! $request->routeIs('logout')) {
            return redirect()->route('password.change.edit');
        }

        return $next($request);
    }
}
