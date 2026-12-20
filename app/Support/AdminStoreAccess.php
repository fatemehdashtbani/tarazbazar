<?php

namespace App\Support;

use App\Enums\UserRole;
use App\Models\Store;
use App\Models\User;
use Illuminate\Http\Request;

/**
 * Session state for an admin who opened a store seller panel for troubleshooting.
 */
class AdminStoreAccess
{
    private const SESSION_KEY = 'admin_store_access';

    /**
     * Remember that the given admin is working inside the given store panel.
     */
    public static function start(Request $request, User $admin, Store $store): void
    {
        $request->session()->put(self::SESSION_KEY, [
            'admin_id' => $admin->getKey(),
            'store_id' => $store->getKey(),
        ]);
    }

    /**
     * Forget the store panel that the admin opened.
     */
    public static function stop(Request $request): void
    {
        $request->session()->forget(self::SESSION_KEY);
    }

    /**
     * Get the store that the current admin opened, if any.
     */
    public static function activeStore(Request $request): ?Store
    {
        if (! $request->hasSession()) {
            return null;
        }

        $data = $request->session()->get(self::SESSION_KEY);
        $user = $request->user();

        if (! is_array($data) || $user === null || $user->role !== UserRole::Admin) {
            return null;
        }

        if ((int) ($data['admin_id'] ?? 0) !== (int) $user->getKey()) {
            return null;
        }

        return Store::query()->find($data['store_id'] ?? null);
    }
}
