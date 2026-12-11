<?php

namespace Tests\Feature\Storefront;

use App\Models\Product;
use App\Models\Store;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StorefrontSearchTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_search_published_products_of_a_store(): void
    {
        $store = Store::factory()->create();
        Product::factory()->for($store)->create(['title' => 'Handmade rug']);
        Product::factory()->for($store)->create(['title' => 'Copper pot']);

        $this->get(route('shop.show', ['store' => $store->slug, 'q' => 'rug']))
            ->assertOk()
            ->assertSee('Handmade rug')
            ->assertDontSee('Copper pot')
            ->assertSee('نتایج جستجو برای «rug»');
    }

    public function test_search_does_not_show_draft_products(): void
    {
        $store = Store::factory()->create();
        Product::factory()->for($store)->create([
            'title' => 'Draft rug',
            'is_published' => false,
        ]);

        $this->get(route('shop.show', ['store' => $store->slug, 'q' => 'rug']))
            ->assertOk()
            ->assertDontSee('Draft rug')
            ->assertSee('محصولی با این جستجو پیدا نشد.');
    }

    public function test_search_matches_titles_case_insensitively(): void
    {
        $store = Store::factory()->create();
        Product::factory()->for($store)->create(['title' => 'Handmade rug']);

        $this->get(route('shop.show', ['store' => $store->slug, 'q' => 'HANDMADE']))
            ->assertOk()
            ->assertSee('Handmade rug');
    }

    public function test_storefront_renders_the_search_form_with_the_current_query(): void
    {
        $store = Store::factory()->create();

        $this->get(route('shop.show', ['store' => $store->slug, 'q' => 'rug']))
            ->assertOk()
            ->assertSee('shop-search-form', false)
            ->assertSee('value="rug"', false);
    }
}
