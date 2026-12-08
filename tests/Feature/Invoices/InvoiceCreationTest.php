<?php

namespace Tests\Feature\Invoices;

use App\Models\Invoice;
use App\Models\Product;
use App\Models\Store;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InvoiceCreationTest extends TestCase
{
    use RefreshDatabase;

    public function test_seller_can_create_buy_invoice_and_increase_stock(): void
    {
        $store = Store::factory()->create();
        $seller = User::factory()->seller($store)->create();
        $product = Product::factory()->for($store)->create([
            'title' => 'Rug',
            'stock' => 5,
        ]);

        $response = $this->actingAs($seller)->post(route('seller.invoices.store'), [
            'type' => 'buy',
            'items' => [
                ['product_id' => $product->id, 'quantity' => 3, 'unit_price' => '1000.00'],
            ],
        ]);

        $response->assertRedirect(route('seller.invoices.index'));
        $response->assertSessionHasNoErrors();

        $invoice = Invoice::sole();

        $this->assertSame($store->id, $invoice->store_id);
        $this->assertSame('buy', $invoice->type->value);
        $this->assertSame('3000.00', $invoice->total_amount);
        $this->assertDatabaseHas('invoice_items', [
            'invoice_id' => $invoice->id,
            'product_id' => $product->id,
            'quantity' => 3,
            'line_total' => 3000,
        ]);
        $this->assertSame(8, $product->fresh()->stock);
    }

    public function test_seller_can_create_sell_invoice_and_decrease_stock(): void
    {
        $store = Store::factory()->create();
        $seller = User::factory()->seller($store)->create();
        $product = Product::factory()->for($store)->create(['stock' => 10]);

        $response = $this->actingAs($seller)->post(route('seller.invoices.store'), [
            'type' => 'sell',
            'items' => [
                ['product_id' => $product->id, 'quantity' => 4, 'unit_price' => '2500.00'],
            ],
        ]);

        $response->assertRedirect(route('seller.invoices.index'));

        $invoice = Invoice::sole();

        $this->assertSame('sell', $invoice->type->value);
        $this->assertSame('10000.00', $invoice->total_amount);
        $this->assertSame(6, $product->fresh()->stock);
    }

    public function test_invoice_totals_are_summed_across_multiple_items(): void
    {
        $store = Store::factory()->create();
        $seller = User::factory()->seller($store)->create();
        $firstProduct = Product::factory()->for($store)->create(['stock' => 5]);
        $secondProduct = Product::factory()->for($store)->create(['stock' => 10]);

        $this->actingAs($seller)->post(route('seller.invoices.store'), [
            'type' => 'buy',
            'items' => [
                ['product_id' => $firstProduct->id, 'quantity' => 2, 'unit_price' => '100.00'],
                ['product_id' => $secondProduct->id, 'quantity' => 1, 'unit_price' => '50.50'],
            ],
        ])->assertRedirect(route('seller.invoices.index'));

        $invoice = Invoice::sole();

        $this->assertSame('250.50', $invoice->total_amount);
        $this->assertSame(2, $invoice->items()->count());
        $this->assertSame(7, $firstProduct->fresh()->stock);
        $this->assertSame(11, $secondProduct->fresh()->stock);
    }

    public function test_invoice_is_created_for_the_authenticated_sellers_store_regardless_of_payload_store_id(): void
    {
        $sellerStore = Store::factory()->create();
        $otherStore = Store::factory()->create();
        $seller = User::factory()->seller($sellerStore)->create();
        $product = Product::factory()->for($sellerStore)->create(['stock' => 1]);

        $this->actingAs($seller)->post(route('seller.invoices.store'), [
            'store_id' => $otherStore->id,
            'type' => 'buy',
            'items' => [
                ['product_id' => $product->id, 'quantity' => 1, 'unit_price' => '10.00'],
            ],
        ])->assertRedirect(route('seller.invoices.index'));

        $this->assertSame($sellerStore->id, Invoice::sole()->store_id);
    }

    public function test_invoice_requires_at_least_one_item(): void
    {
        $store = Store::factory()->create();
        $seller = User::factory()->seller($store)->create();

        $response = $this->actingAs($seller)->post(route('seller.invoices.store'), [
            'type' => 'buy',
            'items' => [],
        ]);

        $response->assertSessionHasErrors('items');
        $this->assertDatabaseCount('invoices', 0);
    }

    public function test_customer_cannot_create_invoices(): void
    {
        $customer = User::factory()->customer()->create();
        $product = Product::factory()->create();

        $this->actingAs($customer)
            ->post(route('seller.invoices.store'), [
                'type' => 'buy',
                'items' => [
                    ['product_id' => $product->id, 'quantity' => 1, 'unit_price' => '10.00'],
                ],
            ])
            ->assertForbidden();

        $this->assertDatabaseCount('invoices', 0);
    }

    public function test_suspended_seller_cannot_create_invoices(): void
    {
        $seller = User::factory()->suspendedSeller()->create();
        $product = Product::factory()->for($seller->store)->create();

        $this->actingAs($seller)
            ->post(route('seller.invoices.store'), [
                'type' => 'buy',
                'items' => [
                    ['product_id' => $product->id, 'quantity' => 1, 'unit_price' => '10.00'],
                ],
            ])
            ->assertForbidden();

        $this->assertDatabaseCount('invoices', 0);
    }

    public function test_guest_is_redirected_to_login_from_invoice_index(): void
    {
        $this->get(route('seller.invoices.index'))
            ->assertRedirect(route('login'));
    }
}
