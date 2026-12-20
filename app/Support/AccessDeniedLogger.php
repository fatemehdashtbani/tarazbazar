<?php

namespace App\Support;

use App\Models\User;
use App\Services\AuditLogger;
use Illuminate\Http\Request;
use Throwable;

class AccessDeniedLogger
{
    /**
     * Write an audit row for a refused panel access.
     */
    public static function record(Request $request, ?User $actor = null): void
    {
        try {
            $actor ??= $request->user();

            app(AuditLogger::class)->record(
                $actor?->store,
                $actor,
                'access.denied',
                null,
                [
                    'method' => $request->method(),
                    'path' => '/'.ltrim($request->path(), '/'),
                    'ip' => $request->ip(),
                ],
            );
        } catch (Throwable) {
            // Never replace the access error when audit logging fails.
        }
    }
}
