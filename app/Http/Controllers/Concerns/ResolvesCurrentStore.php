<?php

namespace App\Http\Controllers\Concerns;

use App\Models\Store;
use Illuminate\Http\Request;

trait ResolvesCurrentStore
{
    /**
     * Resolve the store that belongs to the authenticated seller.
     */
    private function currentStore(Request $request): Store
    {
        $store = $request->user()->store;

        abort_if($store === null, 403, 'No store is associated with this account.');

        return $store;
    }
}
