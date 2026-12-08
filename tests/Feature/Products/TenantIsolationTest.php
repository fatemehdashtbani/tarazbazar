<?php

namespace Tests\Feature\Products;

use App\Models\Product;
use App\Models\Store;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TenantIsolationTest extends TestCase
{
    use RefreshDatabase;

    public function test_seller_cannot_edit_product_of_another_store(): void
    {
        $seller = User::factory()->seller()->create();
        $foreignProduct = Product::factory()->create(['title' => 'Foreign secret']);

        $this->actingAs($seller)
            ->get(route('seller.products.edit', $foreignProduct))
            ->assertNotFound();
    }

    public function test_seller_cannot_update_product_of_another_store(): void
    {
        $seller = User::factory()->seller()->create();
        $foreignProduct = Product::factory()->create(['title' => 'Foreign secret']);

        $this->actingAs($seller)
            ->put(route('seller.products.update', $foreignProduct), [
                'title' => 'Stolen product',
                'price' => '1.00',
                'stock' => 1,
            ])
            ->assertNotFound();

        $this->assertDatabaseHas('products', [
            'id' => $foreignProduct->id,
            'title' => 'Foreign secret',
        ]);
    }

    public function test_seller_cannot_view_product_of_another_store(): void
    {
        $seller = User::factory()->seller()->create();
        $foreignProduct = Product::factory()->create();

        $this->actingAs($seller)
            ->get(route('seller.products.show', $foreignProduct))
            ->assertNotFound();
    }

    public function test_seller_cannot_delete_product_of_another_store(): void
    {
        $seller = User::factory()->seller()->create();
        $foreignProduct = Product::factory()->create();

        $this->actingAs($seller)
            ->delete(route('seller.products.destroy', $foreignProduct))
            ->assertNotFound();

        $this->assertModelExists($foreignProduct);
    }

    public function test_seller_can_update_their_own_product(): void
    {
        $store = Store::factory()->create();
        $seller = User::factory()->seller($store)->create();
        $product = Product::factory()->for($store)->create(['title' => 'Old title']);

        $this->actingAs($seller)
            ->put(route('seller.products.update', $product), [
                'title' => 'New title',
                'price' => '2500.00',
                'stock' => 12,
            ])
            ->assertRedirect(route('seller.products.index'));

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'store_id' => $store->id,
            'title' => 'New title',
            'stock' => 12,
        ]);
    }

    public function test_seller_can_delete_their_own_product(): void
    {
        $store = Store::factory()->create();
        $seller = User::factory()->seller($store)->create();
        $product = Product::factory()->for($store)->create();

        $this->actingAs($seller)
            ->delete(route('seller.products.destroy', $product))
            ->assertRedirect(route('seller.products.index'));

        $this->assertModelMissing($product);
    }
}
