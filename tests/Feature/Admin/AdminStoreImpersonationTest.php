<?php

namespace Tests\Feature\Admin;

use App\Models\Product;
use App\Models\Store;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminStoreImpersonationTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_enter_a_store_panel_work_there_and_leave(): void
    {
        $admin = User::factory()->admin()->create();
        $store = Store::factory()->create(['name' => 'Alpha Market']);
        User::factory()->seller($store)->create();
        Product::factory()->for($store)->create(['title' => 'Existing Product']);

        $this->actingAs($admin)
            ->post(route('admin.stores.enter', $store))
            ->assertRedirect(route('seller.dashboard'))
            ->assertSessionHas('admin_store_access');

        $this->assertDatabaseHas('audit_logs', [
            'store_id' => $store->id,
            'actor_id' => $admin->id,
            'action' => 'store.entered',
        ]);

        $this->actingAs($admin)
            ->get(route('seller.dashboard'))
            ->assertOk()
            ->assertSee('Alpha Market')
            ->assertSee('خروج از پنل فروشگاه')
            ->assertSee('Existing Product');

        $this->actingAs($admin)
            ->get(route('seller.products.index'))
            ->assertOk()
            ->assertSee('Existing Product')
            ->assertSee('Alpha Market');

        $this->actingAs($admin)
            ->post(route('seller.products.store'), [
                'title' => 'Support Product',
                'price' => 1000,
                'stock' => 3,
            ])
            ->assertRedirect(route('seller.products.index'))
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('products', [
            'store_id' => $store->id,
            'title' => 'Support Product',
        ]);

        $this->actingAs($admin)
            ->post(route('admin.stores.leave'))
            ->assertRedirect(route('admin.stores.show', $store))
            ->assertSessionMissing('admin_store_access');

        $this->assertDatabaseHas('audit_logs', [
            'store_id' => $store->id,
            'actor_id' => $admin->id,
            'action' => 'store.left',
        ]);

        $this->actingAs($admin)
            ->get(route('seller.dashboard'))
            ->assertForbidden();
    }

    public function test_admin_cannot_enter_the_panel_of_a_suspended_store(): void
    {
        $admin = User::factory()->admin()->create();
        $store = Store::factory()->suspended()->create();

        $this->actingAs($admin)
            ->post(route('admin.stores.enter', $store))
            ->assertRedirect(route('admin.stores.show', $store))
            ->assertSessionHasErrors('store');

        $this->assertDatabaseMissing('audit_logs', ['action' => 'store.entered']);

        $this->actingAs($admin)
            ->get(route('seller.dashboard'))
            ->assertForbidden();
    }

    public function test_sellers_customers_and_guests_cannot_enter_a_store_panel(): void
    {
        $store = Store::factory()->create();
        $seller = User::factory()->seller($store)->create();
        $customer = User::factory()->customer()->create();

        $this->actingAs($seller)
            ->post(route('admin.stores.enter', $store))
            ->assertForbidden();

        $this->actingAs($customer)
            ->post(route('admin.stores.enter', $store))
            ->assertForbidden();

        $this->post('/logout');
        $this->post(route('admin.stores.enter', $store))
            ->assertRedirect(route('login'));
    }
}
