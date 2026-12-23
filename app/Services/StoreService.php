<?php

namespace App\Services;

use App\Enums\StorePlan;
use App\Enums\StoreStatus;
use App\Models\Store;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class StoreService
{
    public function __construct(private readonly AuditLogger $audit) {}

    public function updateStatus(Store $store, StoreStatus $status, ?User $actor = null, ?string $reason = null): Store
    {
        $previous = $store->status;

        $store->update(['status' => $status]);

        $this->audit->record($store, $actor, 'store.status.updated', $store, array_filter([
            'from' => $previous->value,
            'to' => $status->value,
            'reason' => $reason,
        ], fn (mixed $value): bool => $value !== null && $value !== ''));

        return $store;
    }

    public function updatePlan(Store $store, StorePlan $plan, ?User $actor = null): Store
    {
        $previous = $store->plan;
        $attributes = ['plan' => $plan];

        if ($plan === StorePlan::Free) {
            $attributes['pro_expires_at'] = null;
        }

        if ($plan === StorePlan::Pro) {
            $attributes['pro_expiry_warned_at'] = null;
        }

        $store->update($attributes);

        $this->audit->record($store, $actor, 'store.plan.updated', $store, [
            'from' => $previous->value,
            'to' => $plan->value,
        ]);

        return $store;
    }

    public function updateSlug(Store $store, string $slug, ?User $actor = null): Store
    {
        $previous = $store->slug;

        $store->update(['slug' => $slug]);

        $this->audit->record($store, $actor, 'store.slug.updated', $store, [
            'from' => $previous,
            'to' => $slug,
        ]);

        return $store;
    }

    /**
     * Delete a store, unless it already has invoices.
     *
     * @throws ValidationException
     */
    public function delete(Store $store, ?User $actor = null, ?string $reason = null): void
    {
        if ($store->invoices()->exists()) {
            throw ValidationException::withMessages([
                'store' => 'این فروشگاه فاکتور دارد و حذف نمی‌شود، چون سابقه حسابداری باید حفظ شود.',
            ]);
        }

        $reason = trim((string) $reason);

        if ($reason === '') {
            throw ValidationException::withMessages([
                'reason' => 'دلیل حذف را وارد کنید.',
            ]);
        }

        $storeId = $store->getKey();
        $storeName = $store->name;
        $storeSlug = $store->slug;

        DB::transaction(fn () => $store->delete());

        $this->audit->record(null, $actor, 'store.deleted', null, [
            'store_id' => $storeId,
            'store_name' => $storeName,
            'store_slug' => $storeSlug,
            'reason' => $reason,
        ]);
    }
}
