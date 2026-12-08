<?php

namespace Tests\Feature\Invoices;

use App\Models\Product;
use App\Models\Store;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StockInvariantTest extends TestCase
{
    use RefreshDatabase;

    public function test_seller_cannot_sell_more_than_available_stock(): void
    {
        $store = Store::factory()->create();
        $seller = User::factory()->seller($store)->create();
        $product = Product::factory()->for($store)->create([
            'title' => 'Rug',
            'stock' => 5,
        ]);

        $response = $this->actingAs($seller)->postJson(route('seller.invoices.store'), [
            'type' => 'sell',
            'items' => [
                ['product_id' => $product->id, 'quantity' => 6, 'unit_price' => '1000.00'],
            ],
        ]);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors([
                'items.0.quantity' => 'Insufficient stock for "Rug". Available: 5.',
            ]);

        $this->assertDatabaseCount('invoices', 0);
        $this->assertSame(5, $product->fresh()->stock);
    }

    public function test_selling_all_available_stock_is_allowed(): void
    {
        $store = Store::factory()->create();
        $seller = User::factory()->seller($store)->create();
        $product = Product::factory()->for($store)->create(['stock' => 5]);

        $this->actingAs($seller)->post(route('seller.invoices.store'), [
            'type' => 'sell',
            'items' => [
                ['product_id' => $product->id, 'quantity' => 5, 'unit_price' => '1000.00'],
            ],
        ])->assertRedirect(route('seller.invoices.index'));

        $this->assertSame(0, $product->fresh()->stock);
    }

    public function test_failing_line_prevents_any_stock_changes(): void
    {
        $store = Store::factory()->create();
        $seller = User::factory()->seller($store)->create();
        $availableProduct = Product::factory()->for($store)->create(['stock' => 10]);
        $emptyProduct = Product::factory()->for($store)->create(['stock' => 0]);

        $response = $this->actingAs($seller)->postJson(route('seller.invoices.store'), [
            'type' => 'sell',
            'items' => [
                ['product_id' => $availableProduct->id, 'quantity' => 1, 'unit_price' => '100.00'],
                ['product_id' => $emptyProduct->id, 'quantity' => 1, 'unit_price' => '100.00'],
            ],
        ]);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors(['items.1.quantity']);

        $this->assertDatabaseCount('invoices', 0);
        $this->assertDatabaseCount('invoice_items', 0);
        $this->assertSame(10, $availableProduct->fresh()->stock);
        $this->assertSame(0, $emptyProduct->fresh()->stock);
    }

    public function test_buy_invoice_has_no_stock_upper_bound(): void
    {
        $store = Store::factory()->create();
        $seller = User::factory()->seller($store)->create();
        $product = Product::factory()->for($store)->create(['stock' => 0]);

        $this->actingAs($seller)->post(route('seller.invoices.store'), [
            'type' => 'buy',
            'items' => [
                ['product_id' => $product->id, 'quantity' => 1000, 'unit_price' => '10.00'],
            ],
        ])->assertRedirect(route('seller.invoices.index'));

        $this->assertSame(1000, $product->fresh()->stock);
        $this->assertDatabaseCount('invoices', 1);
    }
}
