<?php

namespace Tests\Feature\Storefront;

use App\Models\Invoice;
use App\Models\Product;
use App\Models\Store;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CheckoutTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login_from_checkout(): void
    {
        $store = Store::factory()->create();

        $this->get(route('shop.checkout.create', $store))
            ->assertRedirect(route('login'));

        $this->post(route('shop.checkout.store', $store), [
            'name' => 'Sara Ahmadi',
            'phone' => '09120000000',
        ])->assertRedirect(route('login'));
    }

    public function test_authenticated_customer_can_checkout_the_cart(): void
    {
        $customer = User::factory()->customer()->create();
        $store = Store::factory()->create();
        $product = Product::factory()->for($store)->create([
            'title' => 'Handmade rug',
            'price' => '1200.00',
            'stock' => 5,
        ]);

        $this->post(route('shop.cart.store', $store), ['product_id' => $product->id, 'quantity' => 2]);

        $response = $this->actingAs($customer)
            ->post(route('shop.checkout.store', $store), [
                'name' => 'Sara Ahmadi',
                'phone' => '09120000000',
            ]);

        $response->assertRedirect(route('shop.show', $store));
        $response->assertSessionHasNoErrors();

        $invoice = Invoice::sole();

        $this->assertSame('sell', $invoice->type->value);
        $this->assertSame($store->id, $invoice->store_id);
        $this->assertSame('2400.00', $invoice->total_amount);
        $this->assertSame('Sara Ahmadi', $invoice->customer_name);
        $this->assertSame('09120000000', $invoice->customer_phone);

        $this->assertDatabaseHas('invoice_items', [
            'invoice_id' => $invoice->id,
            'product_id' => $product->id,
            'quantity' => 2,
            'unit_price' => 1200,
            'line_total' => 2400,
        ]);

        $this->assertSame(3, $product->fresh()->stock);
        $this->assertNull(session('cart'));
    }

    public function test_customer_name_and_phone_are_required(): void
    {
        $customer = User::factory()->customer()->create();
        $store = Store::factory()->create();
        $product = Product::factory()->for($store)->create(['stock' => 5]);

        $this->post(route('shop.cart.store', $store), ['product_id' => $product->id, 'quantity' => 1]);

        $this->actingAs($customer)
            ->post(route('shop.checkout.store', $store), [])
            ->assertSessionHasErrors(['name', 'phone']);

        $this->assertDatabaseCount('invoices', 0);
        $this->assertSame(5, $product->fresh()->stock);
        $this->assertSame(1, session('cart.items.'.$product->id));
    }

    public function test_checkout_fails_when_stock_is_insufficient(): void
    {
        $store = Store::factory()->create();
        $product = Product::factory()->for($store)->create([
            'title' => 'Rug',
            'stock' => 1,
        ]);

        $this->post(route('shop.cart.store', $store), ['product_id' => $product->id, 'quantity' => 3]);

        $customer = User::factory()->customer()->create();
        $response = $this->actingAs($customer)
            ->post(route('shop.checkout.store', $store), [
                'name' => 'Sara Ahmadi',
                'phone' => '09120000000',
            ]);

        $response->assertSessionHasErrors('cart');
        $response->assertSessionHasErrors([
            'cart' => 'موجودی «Rug» کافی نیست. موجودی فعلی: 1.',
        ]);

        $this->assertDatabaseCount('invoices', 0);
        $this->assertDatabaseCount('invoice_items', 0);
        $this->assertSame(1, $product->fresh()->stock);
        $this->assertSame(3, session('cart.items.'.$product->id));
    }

    public function test_checkout_with_an_empty_cart_is_rejected(): void
    {
        $customer = User::factory()->customer()->create();
        $store = Store::factory()->create();

        $this->actingAs($customer)
            ->post(route('shop.checkout.store', $store), [
                'name' => 'Sara Ahmadi',
                'phone' => '09120000000',
            ])->assertSessionHasErrors('cart');

        $this->assertDatabaseCount('invoices', 0);
    }

    public function test_checkout_page_shows_the_cart_summary(): void
    {
        $store = Store::factory()->create();
        $product = Product::factory()->for($store)->create([
            'title' => 'Handmade rug',
            'price' => '1200.00',
            'stock' => 5,
        ]);

        $customer = User::factory()->customer()->create();
        $this->post(route('shop.cart.store', $store), ['product_id' => $product->id, 'quantity' => 2]);

        $this->actingAs($customer)
            ->get(route('shop.checkout.create', $store))
            ->assertOk()
            ->assertSee('Handmade rug')
            ->assertSee('2,400')
            ->assertSee('شماره تماس');
    }

    public function test_suspended_store_cannot_be_checked_out(): void
    {
        $store = Store::factory()->suspended()->create();

        $this->get(route('shop.checkout.create', $store))->assertNotFound();
        $this->post(route('shop.checkout.store', $store), [
            'name' => 'Sara Ahmadi',
            'phone' => '09120000000',
        ])->assertNotFound();

        $this->assertDatabaseCount('invoices', 0);
    }
}
