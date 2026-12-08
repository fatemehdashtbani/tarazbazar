<?php

namespace Tests\Feature\Invoices;

use App\Models\Invoice;
use App\Models\Product;
use App\Models\Store;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InvoiceTenantIsolationTest extends TestCase
{
    use RefreshDatabase;

    public function test_seller_cannot_create_invoice_with_product_of_another_store(): void
    {
        $seller = User::factory()->seller()->create();
        $foreignProduct = Product::factory()->create(['stock' => 10]);

        $response = $this->actingAs($seller)->postJson(route('seller.invoices.store'), [
            'type' => 'buy',
            'items' => [
                ['product_id' => $foreignProduct->id, 'quantity' => 1, 'unit_price' => '100.00'],
            ],
        ]);

        $response->assertNotFound();
        $this->assertDatabaseCount('invoices', 0);
        $this->assertDatabaseCount('invoice_items', 0);
        $this->assertSame(10, $foreignProduct->fresh()->stock);
    }

    public function test_seller_cannot_mix_their_product_with_another_stores_product(): void
    {
        $store = Store::factory()->create();
        $seller = User::factory()->seller($store)->create();
        $ownProduct = Product::factory()->for($store)->create(['stock' => 5]);
        $foreignProduct = Product::factory()->create(['stock' => 10]);

        $response = $this->actingAs($seller)->postJson(route('seller.invoices.store'), [
            'type' => 'buy',
            'items' => [
                ['product_id' => $ownProduct->id, 'quantity' => 1, 'unit_price' => '100.00'],
                ['product_id' => $foreignProduct->id, 'quantity' => 1, 'unit_price' => '100.00'],
            ],
        ]);

        $response->assertNotFound();
        $this->assertDatabaseCount('invoices', 0);
        $this->assertSame(5, $ownProduct->fresh()->stock);
        $this->assertSame(10, $foreignProduct->fresh()->stock);
    }

    public function test_seller_sees_only_their_own_invoices_in_the_index(): void
    {
        $store = Store::factory()->create();
        $seller = User::factory()->seller($store)->create();
        Invoice::factory()->for($store)->create(['total_amount' => 111.00]);
        Invoice::factory()->create(['total_amount' => 222.00]);

        $this->actingAs($seller)
            ->get(route('seller.invoices.index'))
            ->assertOk()
            ->assertSee('111.00')
            ->assertDontSee('222.00');
    }

    public function test_seller_cannot_view_invoice_of_another_store(): void
    {
        $seller = User::factory()->seller()->create();
        $foreignInvoice = Invoice::factory()->create();

        $this->actingAs($seller)
            ->get(route('seller.invoices.show', $foreignInvoice))
            ->assertNotFound();
    }

    public function test_seller_can_view_their_own_invoice(): void
    {
        $store = Store::factory()->create();
        $seller = User::factory()->seller($store)->create();
        $invoice = Invoice::factory()->for($store)->create(['total_amount' => 123.45]);
        $product = Product::factory()->for($store)->create(['title' => 'Visible product']);
        $invoice->items()->create([
            'product_id' => $product->id,
            'quantity' => 2,
            'unit_price' => 61.72,
            'line_total' => 123.44,
        ]);

        $this->actingAs($seller)
            ->get(route('seller.invoices.show', $invoice))
            ->assertOk()
            ->assertSee('Visible product')
            ->assertSee('123.45');
    }
}
