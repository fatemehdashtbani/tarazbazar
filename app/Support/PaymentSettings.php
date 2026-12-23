<?php

namespace App\Support;

use App\Models\Setting;

class PaymentSettings
{
    private const MERCHANT_KEY = 'zarinpal_merchant_id';

    private const SANDBOX_KEY = 'zarinpal_sandbox';

    /**
     * Get the Zarinpal merchant ID from the admin setting or config fallback.
     */
    public function merchantId(): ?string
    {
        $saved = Setting::query()->find(self::MERCHANT_KEY);

        if ($saved !== null) {
            $value = trim((string) $saved->value);

            return $value !== '' ? $value : null;
        }

        $fallback = trim((string) config('services.zarinpal.merchant_id'));

        return $fallback !== '' ? $fallback : null;
    }

    /**
     * Determine if the Zarinpal sandbox environment is enabled.
     */
    public function sandbox(): bool
    {
        $saved = Setting::query()->find(self::SANDBOX_KEY);

        if ($saved !== null) {
            return (string) $saved->value === '1';
        }

        return (bool) config('services.zarinpal.sandbox', false);
    }

    /**
     * Save the gateway merchant ID and sandbox switch.
     */
    public function update(?string $merchantId, bool $sandbox): void
    {
        Setting::query()->updateOrCreate(
            ['key' => self::MERCHANT_KEY],
            ['value' => trim((string) $merchantId)],
        );

        Setting::query()->updateOrCreate(
            ['key' => self::SANDBOX_KEY],
            ['value' => $sandbox ? '1' : '0'],
        );
    }
}
