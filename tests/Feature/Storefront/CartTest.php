<?php

namespace Tests\Feature\Storefront;

use App\Models\Product;
use App\Models\Store;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CartTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_add_a_product_to_the_cart(): void
    {
        $store = Store::factory()->create();
        $product = Product::factory()->for($store)->create(['stock' => 10]);

        $this->post(route('shop.cart.store', $store), [
            'product_id' => $product->id,
            'quantity' => 2,
        ])->assertRedirect(route('shop.show', $store));

        $this->assertSame(2, session('cart.items.'.$product->id));
    }

    public function test_adding_the_same_product_again_increases_the_quantity(): void
    {
        $store = Store::factory()->create();
        $product = Product::factory()->for($store)->create(['stock' => 10]);

        $this->post(route('shop.cart.store', $store), ['product_id' => $product->id, 'quantity' => 1]);
        $this->post(route('shop.cart.store', $store), ['product_id' => $product->id, 'quantity' => 3]);

        $this->assertSame(4, session('cart.items.'.$product->id));
    }

    public function test_cart_page_lists_products_and_computes_the_total(): void
    {
        $store = Store::factory()->create();
        $first = Product::factory()->for($store)->create([
            'title' => 'Handmade rug',
            'price' => '1200.00',
            'stock' => 10,
        ]);
        $second = Product::factory()->for($store)->create([
            'title' => 'Copper pot',
            'price' => '350.50',
            'stock' => 10,
        ]);

        $this->post(route('shop.cart.store', $store), ['product_id' => $first->id, 'quantity' => 2]);
        $this->post(route('shop.cart.store', $store), ['product_id' => $second->id, 'quantity' => 1]);

        $this->get(route('shop.cart.show', $store))
            ->assertOk()
            ->assertSee('Handmade rug')
            ->assertSee('Copper pot')
            ->assertSee('2,750.50');
    }

    public function test_guest_can_remove_a_product_from_the_cart(): void
    {
        $store = Store::factory()->create();
        $product = Product::factory()->for($store)->create(['stock' => 10]);

        $this->post(route('shop.cart.store', $store), ['product_id' => $product->id, 'quantity' => 2]);

        $this->delete(route('shop.cart.destroy', [$store, $product]))
            ->assertRedirect(route('shop.cart.show', $store));

        $this->assertNull(session('cart.items.'.$product->id));
    }

    public function test_unpublished_product_cannot_be_added_to_the_cart(): void
    {
        $store = Store::factory()->create();
        $product = Product::factory()->for($store)->create(['is_published' => false]);

        $this->post(route('shop.cart.store', $store), [
            'product_id' => $product->id,
            'quantity' => 1,
        ])->assertNotFound();

        $this->assertNull(session('cart'));
    }

    public function test_product_of_another_store_cannot_be_added_to_the_cart(): void
    {
        $store = Store::factory()->create();
        $foreignProduct = Product::factory()->create();

        $this->post(route('shop.cart.store', $store), [
            'product_id' => $foreignProduct->id,
            'quantity' => 1,
        ])->assertNotFound();

        $this->assertNull(session('cart'));
    }

    public function test_cart_requires_a_positive_quantity(): void
    {
        $store = Store::factory()->create();
        $product = Product::factory()->for($store)->create();

        $this->post(route('shop.cart.store', $store), [
            'product_id' => $product->id,
            'quantity' => 0,
        ])->assertSessionHasErrors('quantity');
    }

    public function test_cart_is_not_available_for_a_suspended_store(): void
    {
        $store = Store::factory()->suspended()->create();
        $product = Product::factory()->for($store)->create();

        $this->get(route('shop.cart.show', $store))->assertNotFound();
        $this->post(route('shop.cart.store', $store), [
            'product_id' => $product->id,
            'quantity' => 1,
        ])->assertNotFound();
    }
}
