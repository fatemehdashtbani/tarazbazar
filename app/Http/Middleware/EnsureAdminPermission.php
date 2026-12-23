<?php

namespace App\Http\Middleware;

use App\Enums\AdminPermission;
use App\Enums\UserRole;
use App\Support\AccessDeniedLogger;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureAdminPermission
{
    /**
     * Allow only admins who have the given admin panel permission.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, string $permission): Response
    {
        $user = $request->user();
        $permissionEnum = AdminPermission::tryFrom($permission);

        if ($user === null || $user->role !== UserRole::Admin || $permissionEnum === null || ! $user->hasAdminPermission($permissionEnum)) {
            AccessDeniedLogger::record($request, $user);
            abort(403);
        }

        return $next($request);
    }
}
