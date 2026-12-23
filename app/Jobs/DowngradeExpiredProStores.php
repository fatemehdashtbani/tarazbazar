<?php

namespace App\Jobs;

use App\Enums\StorePlan;
use App\Models\Store;
use App\Services\AuditLogger;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class DowngradeExpiredProStores implements ShouldQueue
{
    use Queueable;

    /**
     * Return every expired Pro store to the Free plan.
     */
    public function handle(AuditLogger $audit): void
    {
        Store::query()
            ->where('plan', StorePlan::Pro)
            ->whereNotNull('pro_expires_at')
            ->where('pro_expires_at', '<=', now())
            ->get()
            ->each(function (Store $store) use ($audit): void {
                $expiredAt = $store->pro_expires_at?->toDateTimeString();

                $store->update([
                    'plan' => StorePlan::Free,
                    'pro_expires_at' => null,
                    'pro_expiry_warned_at' => null,
                ]);

                $audit->record($store, null, 'store.plan.expired', $store, [
                    'from' => StorePlan::Pro->value,
                    'to' => StorePlan::Free->value,
                    'expires_at' => $expiredAt,
                ]);
            });
    }
}
