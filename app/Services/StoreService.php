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
                'store' => 'این فروشگاه فاکتور دارد و حذف نمی‌شود، چون سابقه حسابداری باید حفظ شود.',
            ]);
        }

        DB::transaction(fn () => $store->delete());
    }
}
