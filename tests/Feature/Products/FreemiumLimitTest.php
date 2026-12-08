<?php

namespace Tests\Feature\Products;

use App\Models\Product;
use App\Models\Store;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FreemiumLimitTest extends TestCase
{
    use RefreshDatabase;

    public function test_free_plan_seller_cannot_create_fifty_first_product(): void
    {
        $store = Store::factory()->create();
        $seller = User::factory()->seller($store)->create();
        Product::factory()->count(50)->for($store)->create();

        $response = $this->actingAs($seller)->postJson(route('seller.products.store'), [
            'title' => 'Product fifty-one',
            'price' => '1000.00',
            'stock' => 1,
        ]);

        $response->assertUnprocessable()
            ->assertJsonPath(
                'errors.product.0',
                'You have reached the 50 product limit on the Free plan. Upgrade to Pro to add more products.'
            );
        $this->assertDatabaseCount('products', 50);
    }

    public function test_free_plan_seller_can_create_product_below_the_limit(): void
    {
        $store = Store::factory()->create();
        $seller = User::factory()->seller($store)->create();
        Product::factory()->count(49)->for($store)->create();

        $this->actingAs($seller)->post(route('seller.products.store'), [
            'title' => 'Product fifty',
            'price' => '1000.00',
            'stock' => 1,
        ])->assertRedirect(route('seller.products.index'));

        $this->assertDatabaseCount('products', 50);
        $this->assertDatabaseHas('products', [
            'store_id' => $store->id,
            'title' => 'Product fifty',
        ]);
    }

    public function test_pro_plan_seller_can_create_fifty_first_product(): void
    {
        $store = Store::factory()->pro()->create();
        $seller = User::factory()->seller($store)->create();
        Product::factory()->count(50)->for($store)->create();

        $this->actingAs($seller)->post(route('seller.products.store'), [
            'title' => 'Product fifty-one',
            'price' => '1000.00',
            'stock' => 1,
        ])->assertRedirect(route('seller.products.index'));

        $this->assertDatabaseCount('products', 51);
        $this->assertDatabaseHas('products', [
            'store_id' => $store->id,
            'title' => 'Product fifty-one',
        ]);
    }

    public function test_free_plan_limit_counts_only_the_sellers_own_products(): void
    {
        $store = Store::factory()->create();
        $seller = User::factory()->seller($store)->create();
        Product::factory()->count(49)->for($store)->create();
        Product::factory()->count(5)->create();

        $this->actingAs($seller)->postJson(route('seller.products.store'), [
            'title' => 'Product fifty',
            'price' => '1000.00',
            'stock' => 1,
        ])->assertRedirect(route('seller.products.index'));

        $this->assertSame(50, $store->products()->count());
    }
}
