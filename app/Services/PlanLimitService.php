<?php

namespace App\Services;

use App\Enums\PlanResource;
use App\Models\Store;
use App\Support\PlanSettings;
use Illuminate\Validation\ValidationException;

class PlanLimitService
{
    /**
     * Get the limit of the given resource for the store plan, or null when it is unlimited.
     */
    public function limit(Store $store, PlanResource $resource): ?int
    {
        $limit = app(PlanSettings::class)->limit($store->plan->value, $resource->value);

        return $limit === null ? null : (int) $limit;
    }

    /**
     * Check whether the store has reached the limit of the given resource.
     */
    public function hasReachedLimit(Store $store, PlanResource $resource, int $currentCount): bool
    {
        $limit = $this->limit($store, $resource);

        return $limit !== null && $currentCount >= $limit;
    }

    /**
     * Refuse a new record when the store has reached the plan limit of the resource.
     *
     * @throws ValidationException
     */
    public function ensureCanCreate(Store $store, PlanResource $resource, int $currentCount): void
    {
        if (! $this->hasReachedLimit($store, $resource, $currentCount)) {
            return;
        }

        throw ValidationException::withMessages([
            $resource->errorKey() => $resource->limitReachedMessage((int) $this->limit($store, $resource)),
        ]);
    }
}
