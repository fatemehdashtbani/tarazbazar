<?php

namespace Tests\Feature\Storefront;

use App\Models\Invoice;
use App\Models\Product;
use App\Models\Store;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderHistoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_checkout_adds_the_invoice_to_the_session_history(): void
    {
        $store = Store::factory()->create();
        $product = Product::factory()->for($store)->create([
            'price' => '1200.00',
            'stock' => 5,
        ]);

        $customer = User::factory()->customer()->create();
        $this->post(route('shop.cart.store', $store), ['product_id' => $product->id, 'quantity' => 1]);

        $this->actingAs($customer)
            ->post(route('shop.checkout.store', $store), [
                'name' => 'سارا احمدی',
                'phone' => '09120000000',
            ]);

        $invoice = Invoice::sole();

        $this->assertSame([$invoice->id], session('orders'));
    }

    public function test_guest_sees_their_session_orders(): void
    {
        $store = Store::factory()->create();
        $product = Product::factory()->for($store)->create([
            'price' => '1200.00',
            'stock' => 5,
        ]);

        $customer = User::factory()->customer()->create();
        $this->post(route('shop.cart.store', $store), ['product_id' => $product->id, 'quantity' => 2]);
        $this->actingAs($customer)
            ->post(route('shop.checkout.store', $store), [
                'name' => 'سارا احمدی',
                'phone' => '09120000000',
            ]);

        $invoice = Invoice::sole();

        $this->get(route('shop.orders.index', $store))
            ->assertOk()
            ->assertSee('سفارش‌های من')
            ->assertSee('#'.$invoice->id)
            ->assertSee('2,400')
            ->assertSee('تکمیل شده');
    }

    public function test_order_history_shows_only_the_current_stores_orders(): void
    {
        $store = Store::factory()->create();
        $otherStore = Store::factory()->create();
        $ownInvoice = Invoice::factory()->for($store)->create(['total_amount' => 111.00]);
        $foreignInvoice = Invoice::factory()->for($otherStore)->create(['total_amount' => 222.00]);

        $this->withSession(['orders' => [$ownInvoice->id, $foreignInvoice->id]])
            ->get(route('shop.orders.index', $store))
            ->assertOk()
            ->assertSee('#'.$ownInvoice->id)
            ->assertDontSee('#'.$foreignInvoice->id);
    }

    public function test_order_history_is_empty_without_session_orders(): void
    {
        $store = Store::factory()->create();

        $this->get(route('shop.orders.index', $store))
            ->assertOk()
            ->assertSee('هنوز سفارشی ثبت نکرده‌اید.');
    }

    public function test_order_history_is_not_available_for_a_suspended_store(): void
    {
        $store = Store::factory()->suspended()->create();

        $this->get(route('shop.orders.index', $store))->assertNotFound();
    }
}
