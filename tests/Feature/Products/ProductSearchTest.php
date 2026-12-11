<?php

namespace Tests\Feature\Products;

use App\Models\Product;
use App\Models\Store;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductSearchTest extends TestCase
{
    use RefreshDatabase;

    public function test_seller_can_search_products_by_title(): void
    {
        $store = Store::factory()->create();
        $seller = User::factory()->seller($store)->create();
        Product::factory()->for($store)->create(['title' => 'Handmade rug']);
        Product::factory()->for($store)->create(['title' => 'Copper pot']);

        $this->actingAs($seller)
            ->get(route('seller.products.index', ['q' => 'rug']))
            ->assertOk()
            ->assertSee('Handmade rug')
            ->assertDontSee('Copper pot');
    }

    public function test_seller_can_filter_products_by_publication_status(): void
    {
        $store = Store::factory()->create();
        $seller = User::factory()->seller($store)->create();
        Product::factory()->for($store)->create(['title' => 'Live rug']);
        Product::factory()->for($store)->create(['title' => 'Draft rug', 'is_published' => false]);

        $this->actingAs($seller)
            ->get(route('seller.products.index', ['status' => 'draft']))
            ->assertOk()
            ->assertSee('Draft rug')
            ->assertDontSee('Live rug');

        $this->actingAs($seller)
            ->get(route('seller.products.index', ['status' => 'published']))
            ->assertOk()
            ->assertSee('Live rug')
            ->assertDontSee('Draft rug');
    }

    public function test_search_does_not_reveal_products_of_another_store(): void
    {
        $store = Store::factory()->create();
        $seller = User::factory()->seller($store)->create();
        Product::factory()->create(['title' => 'Foreign rug']);

        $this->actingAs($seller)
            ->get(route('seller.products.index', ['q' => 'rug']))
            ->assertOk()
            ->assertDontSee('Foreign rug')
            ->assertSee('محصولی با این جستجو پیدا نشد.');
    }

    public function test_search_keeps_the_query_string_in_pagination_links(): void
    {
        $store = Store::factory()->create();
        $seller = User::factory()->seller($store)->create();
        Product::factory()->count(16)->for($store)->create(['title' => 'Rug']);

        $this->actingAs($seller)
            ->get(route('seller.products.index', ['q' => 'Rug']))
            ->assertOk()
            ->assertSee('q=Rug', false);
    }
}
