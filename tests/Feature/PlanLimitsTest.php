<?php

namespace Tests\Feature;

use App\Enums\StoreRole;
use App\Models\Invoice;
use App\Models\Product;
use App\Models\Store;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PlanLimitsTest extends TestCase
{
    use RefreshDatabase;

    public function test_free_store_cannot_create_fifty_first_invoice(): void
    {
        $store = Store::factory()->create();
        $seller = User::factory()->seller($store)->create();
        $product = Product::factory()->for($store)->create(['stock' => 10]);
        Invoice::factory()->count(50)->for($store)->create();

        $response = $this->actingAs($seller)->postJson(route('seller.invoices.store'), [
            'type' => 'buy',
            'items' => [
                ['product_id' => $product->id, 'quantity' => 1, 'unit_price' => '1000.00'],
            ],
        ]);

        $response->assertUnprocessable()
            ->assertJsonPath(
                'errors.invoice.0',
                'به سقف 50 فاکتور در پلن رایگان رسیده‌اید. برای ثبت فاکتور بیشتر به پلن ویژه ارتقا دهید.',
            );
        $this->assertSame(50, $store->invoices()->count());
    }

    public function test_free_store_can_create_fiftieth_invoice(): void
    {
        $store = Store::factory()->create();
        $seller = User::factory()->seller($store)->create();
        $product = Product::factory()->for($store)->create(['stock' => 10]);
        Invoice::factory()->count(49)->for($store)->create();

        $this->actingAs($seller)->post(route('seller.invoices.store'), [
            'type' => 'buy',
            'items' => [
                ['product_id' => $product->id, 'quantity' => 1, 'unit_price' => '1000.00'],
            ],
        ])->assertRedirect(route('seller.invoices.index'));

        $this->assertSame(50, $store->invoices()->count());
        $this->assertSame(11, $product->fresh()->stock);
    }

    public function test_pro_store_can_create_fifty_first_invoice(): void
    {
        $store = Store::factory()->pro()->create();
        $seller = User::factory()->seller($store)->create();
        $product = Product::factory()->for($store)->create(['stock' => 10]);
        Invoice::factory()->count(50)->for($store)->create();

        $this->actingAs($seller)->post(route('seller.invoices.store'), [
            'type' => 'buy',
            'items' => [
                ['product_id' => $product->id, 'quantity' => 1, 'unit_price' => '1000.00'],
            ],
        ])->assertRedirect(route('seller.invoices.index'));

        $this->assertSame(51, $store->invoices()->count());
    }

    public function test_free_invoice_limit_counts_only_the_sellers_own_store(): void
    {
        $store = Store::factory()->create();
        $seller = User::factory()->seller($store)->create();
        $product = Product::factory()->for($store)->create(['stock' => 10]);
        Invoice::factory()->count(49)->for($store)->create();
        Invoice::factory()->count(5)->create();

        $this->actingAs($seller)->post(route('seller.invoices.store'), [
            'type' => 'buy',
            'items' => [
                ['product_id' => $product->id, 'quantity' => 1, 'unit_price' => '1000.00'],
            ],
        ])->assertRedirect(route('seller.invoices.index'));

        $this->assertSame(50, $store->invoices()->count());
    }

    public function test_invoice_limit_comes_from_plan_config(): void
    {
        config(['plans.limits.free.invoices' => 2]);

        $store = Store::factory()->create();
        $seller = User::factory()->seller($store)->create();
        $product = Product::factory()->for($store)->create(['stock' => 10]);
        Invoice::factory()->count(2)->for($store)->create();

        $this->actingAs($seller)->postJson(route('seller.invoices.store'), [
            'type' => 'buy',
            'items' => [
                ['product_id' => $product->id, 'quantity' => 1, 'unit_price' => '1000.00'],
            ],
        ])->assertUnprocessable()
            ->assertJsonPath(
                'errors.invoice.0',
                'به سقف 2 فاکتور در پلن رایگان رسیده‌اید. برای ثبت فاکتور بیشتر به پلن ویژه ارتقا دهید.',
            );

        $this->assertSame(2, $store->invoices()->count());
    }

    public function test_free_store_cannot_add_team_members(): void
    {
        $owner = User::factory()->seller($store = Store::factory()->create())->create();
        $invitee = User::factory()->create(['email' => 'new@example.com']);

        $this->actingAs($owner)
            ->post(route('seller.team.store'), [
                'email' => 'new@example.com',
                'role' => StoreRole::Manager->value,
            ])
            ->assertSessionHasErrors([
                'member' => 'افزودن اعضا فقط در پلن ویژه (Pro) فعال است. برای افزودن عضو به پلن ویژه ارتقا دهید.',
            ]);

        $this->assertDatabaseMissing('store_memberships', [
            'store_id' => $store->id,
            'user_id' => $invitee->id,
        ]);
    }

    public function test_pro_store_can_add_team_members(): void
    {
        $owner = User::factory()->seller($store = Store::factory()->pro()->create())->create();
        $invitee = User::factory()->create(['email' => 'new@example.com']);

        $this->actingAs($owner)
            ->post(route('seller.team.store'), [
                'email' => 'new@example.com',
                'role' => StoreRole::Manager->value,
            ])
            ->assertRedirect(route('seller.team.index'));

        $this->assertDatabaseHas('store_memberships', [
            'store_id' => $store->id,
            'user_id' => $invitee->id,
            'role' => StoreRole::Manager->value,
        ]);
    }
}
