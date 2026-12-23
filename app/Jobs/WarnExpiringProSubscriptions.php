<?php

namespace App\Jobs;

use App\Enums\StorePlan;
use App\Models\Store;
use App\Notifications\ProExpiryWarningNotification;
use App\Services\AuditLogger;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Notification;

class WarnExpiringProSubscriptions implements ShouldQueue
{
    use Queueable;

    /**
     * Days before expiry when the seller receives the first warning.
     */
    public const WARN_BEFORE_DAYS = 7;

    /**
     * Send one expiry warning email to Pro store owners one week before expiry.
     */
    public function handle(AuditLogger $audit): void
    {
        $now = now();
        $threshold = $now->copy()->addDays(self::WARN_BEFORE_DAYS);

        Store::query()
            ->where('plan', StorePlan::Pro)
            ->whereNotNull('pro_expires_at')
            ->where('pro_expires_at', '>', $now)
            ->where('pro_expires_at', '<=', $threshold)
            ->whereNull('pro_expiry_warned_at')
            ->with(['owners.user'])
            ->get()
            ->each(function (Store $store) use ($audit): void {
                $emails = $store->owners
                    ->pluck('user.email')
                    ->filter(fn (?string $email): bool => filled($email))
                    ->unique()
                    ->values();

                foreach ($emails as $email) {
                    Notification::route('mail', $email)->notify(new ProExpiryWarningNotification($store));
                }

                $store->forceFill(['pro_expiry_warned_at' => now()])->save();

                $audit->record($store, null, 'store.pro.expiry_warning_sent', $store, [
                    'emails' => $emails->all(),
                    'expires_at' => $store->pro_expires_at?->toDateTimeString(),
                ]);
            });
    }
}
