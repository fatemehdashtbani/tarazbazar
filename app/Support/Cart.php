<?php

namespace App\Support;

use App\Models\Product;
use App\Models\Store;

class Cart
{
    private const SESSION_KEY = 'cart';

    /**
     * Add a product to the session cart, replacing the cart when it belongs to another store.
     */
    public function add(Store $store, Product $product, int $quantity = 1): void
    {
        $cart = $this->raw();

        if ($this->storeId($cart) !== $store->getKey()) {
            $cart = ['store_id' => $store->getKey(), 'items' => []];
        }

        $items = $cart['items'] ?? [];
        $items[$product->getKey()] = ($items[$product->getKey()] ?? 0) + $quantity;

        $cart['items'] = $items;

        session()->put(self::SESSION_KEY, $cart);
    }

    /**
     * Remove a product from the session cart.
     */
    public function remove(Store $store, Product $product): void
    {
        $cart = $this->raw();

        if ($this->storeId($cart) !== $store->getKey()) {
            return;
        }

        unset($cart['items'][$product->getKey()]);

        session()->put(self::SESSION_KEY, $cart);
    }

    /**
     * Resolve the cart lines against the current products of the given store.
     *
     * @return array<int, array{product: Product, quantity: int, line_total: float}>
     */
    public function items(Store $store): array
    {
        $cart = $this->raw();

        if ($this->storeId($cart) !== $store->getKey()) {
            return [];
        }

        $quantities = $cart['items'] ?? [];

        if ($quantities === []) {
            return [];
        }

        $products = $store->products()
            ->whereIn('id', array_keys($quantities))
            ->where('is_published', true)
            ->get()
            ->keyBy(fn (Product $product): int => $product->getKey());

        $lines = [];

        foreach ($quantities as $productId => $quantity) {
            $product = $products->get($productId);
            $quantity = (int) $quantity;

            if ($product === null || $quantity < 1) {
                continue;
            }

            $lines[] = [
                'product' => $product,
                'quantity' => $quantity,
                'line_total' => round($quantity * (float) $product->price, 2),
            ];
        }

        return $lines;
    }

    /**
     * Get the total value of the cart for the given store.
     */
    public function total(Store $store): float
    {
        return round(array_sum(array_column($this->items($store), 'line_total')), 2);
    }

    /**
     * Get the number of units in the cart for the given store.
     */
    public function count(Store $store): int
    {
        return array_sum(array_column($this->items($store), 'quantity'));
    }

    /**
     * Determine whether the cart is empty for the given store.
     */
    public function isEmpty(Store $store): bool
    {
        return $this->items($store) === [];
    }

    /**
     * Remove the whole cart from the session.
     */
    public function clear(): void
    {
        session()->forget(self::SESSION_KEY);
    }

    /**
     * @return array{store_id?: int, items?: array<int, int>}
     */
    private function raw(): array
    {
        $cart = session(self::SESSION_KEY);

        return is_array($cart) ? $cart : [];
    }

    /**
     * @param  array{store_id?: int, items?: array<int, int>}  $cart
     */
    private function storeId(array $cart): int
    {
        return (int) ($cart['store_id'] ?? 0);
    }
}
