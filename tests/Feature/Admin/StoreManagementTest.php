<?php

namespace Tests\Feature\Admin;

use App\Enums\StorePlan;
use App\Enums\StoreStatus;
use App\Models\Invoice;
use App\Models\Product;
use App\Models\Store;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StoreManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_suspend_a_store_and_its_seller_is_then_blocked(): void
    {
        $admin = User::factory()->admin()->create();
        $store = Store::factory()->create();
        $seller = User::factory()->seller($store)->create();

        $response = $this->actingAs($admin)->patch(route('admin.stores.status.update', $store), [
            'status' => 'suspended',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $response->assertSessionHasNoErrors();
        $this->assertSame(StoreStatus::Suspended, $store->fresh()->status);

        $this->post('/logout')->assertRedirect('/');

        $this->post('/login', [
            'email' => $seller->email,
            'password' => 'password',
        ])->assertForbidden();
        $this->assertGuest();

        $this->actingAs($seller)
            ->get(route('seller.dashboard'))
            ->assertForbidden();
    }

    public function test_admin_can_activate_a_suspended_store(): void
    {
        $admin = User::factory()->admin()->create();
        $store = Store::factory()->suspended()->create();
        $seller = User::factory()->seller($store)->create();

        $this->actingAs($admin)->patch(route('admin.stores.status.update', $store), [
            'status' => 'active',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertSame(StoreStatus::Active, $store->fresh()->status);

        $this->post('/logout')->assertRedirect('/');

        $this->post('/login', [
            'email' => $seller->email,
            'password' => 'password',
        ])->assertRedirect(route('seller.dashboard'));
        $this->assertAuthenticatedAs($seller);
    }

    public function test_admin_can_upgrade_a_store_to_the_pro_plan(): void
    {
        $admin = User::factory()->admin()->create();
        $store = Store::factory()->create(['plan' => StorePlan::Free]);

        $response = $this->actingAs($admin)->patch(route('admin.stores.plan.update', $store), [
            'plan' => 'pro',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $response->assertSessionHasNoErrors();
        $this->assertSame(StorePlan::Pro, $store->fresh()->plan);
    }

    public function test_admin_cannot_delete_a_store_that_has_invoices(): void
    {
        $admin = User::factory()->admin()->create();
        $store = Store::factory()->create();
        Invoice::factory()->for($store)->create();

        $response = $this->actingAs($admin)->deleteJson(route('admin.stores.destroy', $store));

        $response->assertUnprocessable()
            ->assertJsonValidationErrors([
                'store' => 'This store has invoices and cannot be deleted because accounting history must be preserved.',
            ]);

        $this->assertModelExists($store);
        $this->assertDatabaseCount('invoices', 1);
    }

    public function test_admin_can_delete_a_store_without_invoices(): void
    {
        $admin = User::factory()->admin()->create();
        $store = Store::factory()->create();
        $product = Product::factory()->for($store)->create();

        $this->actingAs($admin)
            ->delete(route('admin.stores.destroy', $store))
            ->assertRedirect(route('admin.dashboard'))
            ->assertSessionHasNoErrors();

        $this->assertModelMissing($store);
        $this->assertModelMissing($product);
    }

    public function test_seller_cannot_suspend_a_store(): void
    {
        $seller = User::factory()->seller()->create();
        $store = $seller->store;

        $this->actingAs($seller)
            ->patch(route('admin.stores.status.update', $store), ['status' => 'suspended'])
            ->assertForbidden();

        $this->assertSame(StoreStatus::Active, $store->fresh()->status);
    }

    public function test_customer_cannot_delete_a_store(): void
    {
        $customer = User::factory()->customer()->create();
        $store = Store::factory()->create();

        $this->actingAs($customer)
            ->delete(route('admin.stores.destroy', $store))
            ->assertForbidden();

        $this->assertModelExists($store);
    }

    public function test_guest_is_redirected_to_login_from_store_status_update(): void
    {
        $store = Store::factory()->create();

        $this->patch(route('admin.stores.status.update', $store), ['status' => 'suspended'])
            ->assertRedirect(route('login'));
    }

    public function test_status_must_be_a_known_store_status(): void
    {
        $admin = User::factory()->admin()->create();
        $store = Store::factory()->create();

        $this->actingAs($admin)
            ->patch(route('admin.stores.status.update', $store), ['status' => 'blocked'])
            ->assertSessionHasErrors('status');

        $this->assertSame(StoreStatus::Active, $store->fresh()->status);
    }
}
