<?php

namespace App\Services;

use App\Enums\StorePlan;
use App\Models\Product;
use App\Models\Store;
use Illuminate\Validation\ValidationException;

class ProductService
{
    public const FREE_PLAN_PRODUCT_LIMIT = 50;

    /**
     * Create a product for the given store, enforcing the free plan limit.
     *
     * @param  array{title: string, price: numeric-string|int|float, stock: int}  $attributes
     *
     * @throws ValidationException
     */
    public function create(Store $store, array $attributes): Product
    {
        if ($store->plan === StorePlan::Free && $store->products()->count() >= self::FREE_PLAN_PRODUCT_LIMIT) {
            throw ValidationException::withMessages([
                'product' => sprintf(
                    'You have reached the %d product limit on the Free plan. Upgrade to Pro to add more products.',
                    self::FREE_PLAN_PRODUCT_LIMIT,
                ),
            ]);
        }

        return $store->products()->create($attributes);
    }
}
