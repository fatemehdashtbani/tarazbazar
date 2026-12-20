<?php

namespace App\Support;

use App\Models\Setting;

class PlanSettings
{
    private const LIMITS_KEY = 'plan_limits';

    private const PRICE_KEY = 'pro_annual_price_rial';

    /**
     * Get all plan limits with saved admin changes on top of config defaults.
     *
     * @return array<string, array<string, int|null>>
     */
    public function limits(): array
    {
        $defaults = (array) config('plans.limits', []);
        $saved = json_decode((string) (Setting::query()->find(self::LIMITS_KEY)?->value ?? ''), true);

        if (! is_array($saved)) {
            $saved = [];
        }

        foreach ($saved as $plan => $resources) {
            if (! is_array($resources)) {
                continue;
            }

            foreach ($resources as $resource => $limit) {
                $defaults[$plan][$resource] = $limit === null ? null : (int) $limit;
            }
        }

        return $defaults;
    }

    /**
     * Get the limit of one resource on one plan, or null when it is unlimited.
     */
    public function limit(string $plan, string $resource): ?int
    {
        $limit = $this->limits()[$plan][$resource] ?? null;

        return $limit === null ? null : (int) $limit;
    }

    /**
     * Get the saved annual Pro price in rials.
     */
    public function proAnnualPriceRial(): int
    {
        $saved = Setting::query()->find(self::PRICE_KEY)?->value;

        return $saved !== null ? (int) $saved : (int) config('plans.pro.annual_price_rial');
    }

    /**
     * Get the annual Pro price in toman for display.
     */
    public function proAnnualPriceToman(): int
    {
        return intdiv($this->proAnnualPriceRial(), 10);
    }

    /**
     * Save the plan limits.
     *
     * @param  array<string, array<string, int|null>>  $limits
     */
    public function updateLimits(array $limits): void
    {
        Setting::query()->updateOrCreate(
            ['key' => self::LIMITS_KEY],
            ['value' => json_encode($limits)],
        );
    }

    /**
     * Save the annual Pro price in rials.
     */
    public function updateProAnnualPriceRial(int $rial): void
    {
        Setting::query()->updateOrCreate(
            ['key' => self::PRICE_KEY],
            ['value' => (string) $rial],
        );
    }
}
