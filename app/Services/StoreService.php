<?php

namespace App\Services;

use App\Enums\StorePlan;
use App\Enums\StoreStatus;
use App\Models\Store;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class StoreService
{
    public function updateStatus(Store $store, StoreStatus $status): Store
    {
        $store->update(['status' => $status]);

        return $store;
    }

    public function updatePlan(Store $store, StorePlan $plan): Store
    {
        $store->update(['plan' => $plan]);

        return $store;
    }

    /**
     * Delete a store, unless it already has invoices.
     *
     * @throws ValidationException
     */
    public function delete(Store $store): void
    {
        if ($store->invoices()->exists()) {
            throw ValidationException::withMessages([
                'store' => 'This store has invoices and cannot be deleted because accounting history must be preserved.',
            ]);
        }

        DB::transaction(fn () => $store->delete());
    }
}
