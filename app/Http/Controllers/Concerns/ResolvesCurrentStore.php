<?php

namespace App\Http\Controllers\Concerns;

use App\Models\Store;
use App\Support\AdminStoreAccess;
use Illuminate\Http\Request;

trait ResolvesCurrentStore
{
    /**
     * Resolve the store that belongs to the authenticated seller,
     * or the store that the platform admin opened for troubleshooting.
     */
    private function currentStore(Request $request): Store
    {
        $store = AdminStoreAccess::activeStore($request) ?? $request->user()->store;

        abort_if($store === null, 403, 'No store is associated with this account.');

        return $store;
    }
}
