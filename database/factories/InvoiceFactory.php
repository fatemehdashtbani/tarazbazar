<?php

namespace Database\Factories;

use App\Enums\InvoiceType;
use App\Models\Invoice;
use App\Models\Store;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Invoice>
 */
class InvoiceFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'store_id' => Store::factory(),
            'type' => InvoiceType::Sell,
            'total_amount' => fake()->randomFloat(2, 1, 100000),
        ];
    }

    /**
     * Indicate that the invoice is a purchase.
     */
    public function buy(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => InvoiceType::Buy,
        ]);
    }
}
