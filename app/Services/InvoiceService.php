<?php

namespace App\Services;

use App\Enums\InvoiceType;
use App\Enums\PlanResource;
use App\Models\Invoice;
use App\Models\Store;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class InvoiceService
{
    public function __construct(private readonly PlanLimitService $limits) {}

    /**
     * Create an invoice and update the stock of the involved products atomically.
     *
     * @param  array<int, array{product_id: int, quantity: int, unit_price: numeric-string|int|float}>  $items
     * @param  array<string, mixed>  $attributes  Extra invoice attributes, e.g. customer details.
     *
     * @throws ValidationException
     */
    public function create(Store $store, InvoiceType $type, array $items, array $attributes = []): Invoice
    {
        return DB::transaction(function () use ($store, $type, $items, $attributes): Invoice {
            $lockedStore = Store::query()->whereKey($store->getKey())->lockForUpdate()->firstOrFail();

            $this->limits->ensureCanCreate(
                $lockedStore,
                PlanResource::Invoices,
                $lockedStore->invoices()->count(),
            );

            $preparedItems = [];
            $totalAmount = 0.0;

            foreach ($items as $index => $item) {
                $product = $lockedStore->products()
                    ->whereKey($item['product_id'])
                    ->lockForUpdate()
                    ->firstOrFail();

                $quantity = (int) $item['quantity'];

                if ($type === InvoiceType::Sell && $quantity > $product->stock) {
                    throw ValidationException::withMessages([
                        "items.{$index}.quantity" => sprintf(
                            'موجودی «%s» کافی نیست. موجودی فعلی: %d.',
                            $product->title,
                            $product->stock,
                        ),
                    ]);
                }

                $unitPrice = (float) $item['unit_price'];
                $lineTotal = round($quantity * $unitPrice, 2);

                $preparedItems[] = [
                    'product' => $product,
                    'quantity' => $quantity,
                    'unit_price' => $unitPrice,
                    'line_total' => $lineTotal,
                ];

                $totalAmount += $lineTotal;
            }

            $invoice = $lockedStore->invoices()->create([
                'type' => $type,
                'total_amount' => round($totalAmount, 2),
                ...$attributes,
            ]);

            foreach ($preparedItems as $item) {
                $invoice->items()->create([
                    'product_id' => $item['product']->getKey(),
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                    'line_total' => $item['line_total'],
                ]);

                if ($type === InvoiceType::Buy) {
                    $item['product']->increment('stock', $item['quantity']);
                } else {
                    $item['product']->decrement('stock', $item['quantity']);
                }
            }

            return $invoice;
        });
    }
}
