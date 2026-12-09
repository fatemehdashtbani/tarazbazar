<?php

namespace Tests\Feature\Storefront;

use App\Models\Product;
use App\Models\Store;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StorefrontTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_visit_a_storefront_and_see_published_products(): void
    {
        $store = Store::factory()->create(['name' => 'Taraz Textiles']);
        Product::factory()->for($store)->create([
            'title' => 'Handmade rug',
            'price' => '1200.00',
            'stock' => 4,
        ]);
        Product::factory()->for($store)->create([
            'title' => 'Draft rug',
            'is_published' => false,
        ]);

        $this->get(route('shop.show', $store))
            ->assertOk()
            ->assertSee('Taraz Textiles')
            ->assertSee('Handmade rug')
            ->assertSee('1,200.00')
            ->assertDontSee('Draft rug');
    }

    public function test_guest_cannot_visit_a_suspended_store(): void
    {
        $store = Store::factory()->suspended()->create();
        Product::factory()->for($store)->create(['title' => 'Hidden rug']);

        $this->get(route('shop.show', $store))->assertNotFound();
    }

    public function test_unknown_slug_returns_not_found(): void
    {
        $this->get('/shop/does-not-exist')->assertNotFound();
    }

    public function test_seller_can_unpublish_and_republish_a_product(): void
    {
        $store = Store::factory()->create();
        $seller = User::factory()->seller($store)->create();
        $product = Product::factory()->for($store)->create(['title' => 'Visible rug']);

        $this->actingAs($seller)
            ->patch(route('seller.products.visibility.update', $product), ['is_published' => false])
            ->assertRedirect(route('seller.products.index'));

        $this->assertFalse($product->fresh()->is_published);

        $this->get(route('shop.show', $store))
            ->assertOk()
            ->assertDontSee('Visible rug');

        $this->actingAs($seller)
            ->patch(route('seller.products.visibility.update', $product), ['is_published' => true])
            ->assertRedirect(route('seller.products.index'));

        $this->assertTrue($product->fresh()->is_published);

        $this->get(route('shop.show', $store))
            ->assertOk()
            ->assertSee('Visible rug');
    }

    public function test_visibility_value_is_validated(): void
    {
        $store = Store::factory()->create();
        $seller = User::factory()->seller($store)->create();
        $product = Product::factory()->for($store)->create();

        $this->actingAs($seller)
            ->patch(route('seller.products.visibility.update', $product), ['is_published' => 'maybe'])
            ->assertSessionHasErrors('is_published');

        $this->assertTrue($product->fresh()->is_published);
    }

    public function test_seller_cannot_change_visibility_of_another_stores_product(): void
    {
        $seller = User::factory()->seller()->create();
        $foreignProduct = Product::factory()->create();

        $this->actingAs($seller)
            ->patch(route('seller.products.visibility.update', $foreignProduct), ['is_published' => false])
            ->assertNotFound();

        $this->assertTrue($foreignProduct->fresh()->is_published);
    }

    public function test_customer_cannot_change_product_visibility(): void
    {
        $customer = User::factory()->customer()->create();
        $product = Product::factory()->create();

        $this->actingAs($customer)
            ->patch(route('seller.products.visibility.update', $product), ['is_published' => false])
            ->assertForbidden();

        $this->assertTrue($product->fresh()->is_published);
    }

    public function test_seller_product_index_shows_visibility_state(): void
    {
        $store = Store::factory()->create();
        $seller = User::factory()->seller($store)->create();
        Product::factory()->for($store)->create(['title' => 'Live rug']);
        Product::factory()->for($store)->create(['title' => 'Draft rug', 'is_published' => false]);

        $this->actingAs($seller)
            ->get(route('seller.products.index'))
            ->assertOk()
            ->assertSee('Live rug')
            ->assertSee('Draft rug')
            ->assertSee('منتشر شده')
            ->assertSee('پیش‌نویس');
    }
}
