<?php

namespace Tests\Feature\Products;

use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\Product;
use App\Models\Store;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductSoftDeleteTest extends TestCase
{
    use RefreshDatabase;

    public function test_seller_soft_deletes_their_product_instead_of_removing_it(): void
    {
        $store = Store::factory()->create();
        $seller = User::factory()->seller($store)->create();
        $product = Product::factory()->for($store)->create();

        $this->actingAs($seller)
            ->delete(route('seller.products.destroy', $product))
            ->assertRedirect(route('seller.products.index'))
            ->assertSessionHasNoErrors();

        $this->assertSoftDeleted($product);
        $this->assertDatabaseHas('products', ['id' => $product->id]);
    }

    public function test_soft_deleted_product_is_hidden_from_the_seller_product_list(): void
    {
        $store = Store::factory()->create();
        $seller = User::factory()->seller($store)->create();
        $product = Product::factory()->for($store)->create(['title' => 'Deleted rug']);
        $liveProduct = Product::factory()->for($store)->create(['title' => 'Live rug']);

        $this->actingAs($seller)
            ->delete(route('seller.products.destroy', $product))
            ->assertRedirect(route('seller.products.index'));

        $this->actingAs($seller)
            ->get(route('seller.products.index'))
            ->assertOk()
            ->assertSee($liveProduct->title)
            ->assertDontSee($product->title);
    }

    public function test_soft_deleted_product_is_hidden_from_the_public_storefront(): void
    {
        $store = Store::factory()->create();
        $product = Product::factory()->for($store)->create([
            'title' => 'Deleted rug',
            'is_published' => true,
        ]);
        $liveProduct = Product::factory()->for($store)->create([
            'title' => 'Live rug',
            'is_published' => true,
        ]);

        $this->get(route('shop.show', $store))
            ->assertOk()
            ->assertSee($product->title);

        $product->delete();

        $this->get(route('shop.show', $store))
            ->assertOk()
            ->assertSee($liveProduct->title)
            ->assertDontSee($product->title);

        $this->post(route('shop.cart.store', $store), [
            'product_id' => $product->id,
            'quantity' => 1,
        ])->assertNotFound();
    }

    public function test_invoice_of_a_soft_deleted_product_stays_accessible(): void
    {
        $store = Store::factory()->create();
        $seller = User::factory()->seller($store)->create();
        $product = Product::factory()->for($store)->create([
            'title' => 'Handmade rug',
            'stock' => 5,
        ]);

        $this->actingAs($seller)->post(route('seller.invoices.store'), [
            'type' => 'sell',
            'items' => [
                ['product_id' => $product->id, 'quantity' => 2, 'unit_price' => '1500.00'],
            ],
        ])->assertRedirect(route('seller.invoices.index'));

        $invoice = Invoice::sole();

        $this->actingAs($seller)
            ->delete(route('seller.products.destroy', $product))
            ->assertRedirect(route('seller.products.index'));

        $this->assertSoftDeleted($product);

        $this->actingAs($seller)
            ->get(route('seller.invoices.show', $invoice))
            ->assertOk()
            ->assertSee('Handmade rug')
            ->assertSee('3,000');

        $this->assertSame('3000.00', $invoice->fresh()->total_amount);
        $this->assertDatabaseCount('invoice_items', 1);
    }

    public function test_deleting_a_product_used_in_an_invoice_does_not_throw(): void
    {
        $store = Store::factory()->create();
        $seller = User::factory()->seller($store)->create();
        $product = Product::factory()->for($store)->create();
        $invoice = Invoice::factory()->for($store)->create();

        InvoiceItem::factory()->for($invoice)->for($product)->create();

        $this->actingAs($seller)
            ->delete(route('seller.products.destroy', $product))
            ->assertRedirect(route('seller.products.index'))
            ->assertSessionHasNoErrors();

        $this->assertSoftDeleted($product);
        $this->assertDatabaseHas('invoice_items', ['product_id' => $product->id]);
        $this->assertModelExists($invoice);
    }
}
