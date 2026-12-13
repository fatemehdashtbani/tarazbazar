<?php

namespace Tests\Feature\Localization;

use App\Models\Product;
use App\Models\Store;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RtlLocalizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_storefront_is_rendered_right_to_left_in_persian(): void
    {
        $store = Store::factory()->create();
        Product::factory()->for($store)->create(['title' => 'فرش دستباف']);

        $this->get(route('shop.show', $store))
            ->assertOk()
            ->assertSee('lang="fa"', false)
            ->assertSee('dir="rtl"', false)
            ->assertSee('افزودن به سبد خرید')
            ->assertSee('سبد خرید')
            ->assertSee('Vazirmatn');
    }

    public function test_checkout_page_is_rendered_in_persian(): void
    {
        $store = Store::factory()->create();
        $product = Product::factory()->for($store)->create(['stock' => 3]);

        $customer = User::factory()->customer()->create();
        $this->post(route('shop.cart.store', $store), ['product_id' => $product->id, 'quantity' => 1]);

        $this->actingAs($customer)
            ->get(route('shop.checkout.create', $store))
            ->assertOk()
            ->assertSee('تسویه حساب')
            ->assertSee('شماره تماس')
            ->assertSee('ثبت سفارش');
    }

    public function test_login_page_is_rendered_right_to_left(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee('lang="fa"', false)
            ->assertSee('dir="rtl"', false)
            ->assertSee('ورود به تراز بازار');
    }
}
