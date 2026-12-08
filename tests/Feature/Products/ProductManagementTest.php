<?php

namespace Tests\Feature\Products;

use App\Models\Product;
use App\Models\Store;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_seller_can_create_product_for_their_own_store(): void
    {
        $store = Store::factory()->create();
        $seller = User::factory()->seller($store)->create();

        $response = $this->actingAs($seller)->post(route('seller.products.store'), [
            'title' => 'Handmade rug',
            'price' => '125000.00',
            'stock' => 8,
        ]);

        $response->assertRedirect(route('seller.products.index'));
        $response->assertSessionHasNoErrors();
        $this->assertDatabaseHas('products', [
            'store_id' => $store->id,
            'title' => 'Handmade rug',
            'stock' => 8,
        ]);
        $this->assertSame('125000.00', $store->products()->sole()->price);
    }

    public function test_seller_cannot_create_product_without_a_title(): void
    {
        $store = Store::factory()->create();
        $seller = User::factory()->seller($store)->create();

        $response = $this->actingAs($seller)->post(route('seller.products.store'), [
            'price' => '1000.00',
            'stock' => 3,
        ]);

        $response->assertSessionHasErrors('title');
        $this->assertDatabaseCount('products', 0);
    }

    public function test_seller_cannot_assign_product_to_another_store(): void
    {
        $sellerStore = Store::factory()->create();
        $otherStore = Store::factory()->create();
        $seller = User::factory()->seller($sellerStore)->create();

        $this->actingAs($seller)->post(route('seller.products.store'), [
            'title' => 'Smuggled product',
            'price' => '1000.00',
            'stock' => 3,
            'store_id' => $otherStore->id,
        ]);

        $this->assertDatabaseCount('products', 1);
        $this->assertDatabaseHas('products', [
            'store_id' => $sellerStore->id,
            'title' => 'Smuggled product',
        ]);
        $this->assertDatabaseMissing('products', ['store_id' => $otherStore->id]);
    }

    public function test_seller_sees_only_their_own_products_in_the_index(): void
    {
        $store = Store::factory()->create();
        $seller = User::factory()->seller($store)->create();
        Product::factory()->for($store)->create(['title' => 'Own product']);
        Product::factory()->create(['title' => 'Foreign product']);

        $this->actingAs($seller)
            ->get(route('seller.products.index'))
            ->assertOk()
            ->assertSee('Own product')
            ->assertDontSee('Foreign product');
    }

    public function test_customer_cannot_create_products(): void
    {
        $customer = User::factory()->customer()->create();

        $this->actingAs($customer)
            ->post(route('seller.products.store'), [
                'title' => 'Unauthorized product',
                'price' => '1000.00',
                'stock' => 3,
            ])
            ->assertForbidden();

        $this->assertDatabaseCount('products', 0);
    }

    public function test_suspended_seller_cannot_create_products(): void
    {
        $seller = User::factory()->suspendedSeller()->create();

        $this->actingAs($seller)
            ->post(route('seller.products.store'), [
                'title' => 'Suspended product',
                'price' => '1000.00',
                'stock' => 3,
            ])
            ->assertForbidden();

        $this->assertDatabaseCount('products', 0);
    }

    public function test_guest_is_redirected_to_login_from_product_index(): void
    {
        $this->get(route('seller.products.index'))
            ->assertRedirect(route('login'));
    }
}
