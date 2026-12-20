<?php

namespace Tests\Feature\Admin;

use App\Enums\StorePlan;
use App\Enums\StoreRole;
use App\Enums\StoreStatus;
use App\Models\Invoice;
use App\Models\Product;
use App\Models\Store;
use App\Models\StoreMembership;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StoreManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_view_all_details_of_a_store(): void
    {
        $admin = User::factory()->admin()->create();
        $store = Store::factory()->pro()->create(['name' => 'Alpha Market']);
        User::factory()->seller($store)->create([
            'name' => 'Sara Ahmadi',
            'phone' => '09121234567',
            'email' => 'sara@example.com',
        ]);
        $manager = User::factory()->customer()->create([
            'name' => 'Reza Karimi',
            'phone' => '09127654321',
            'email' => 'reza@example.com',
        ]);
        StoreMembership::factory()->for($store)->for($manager)->role(StoreRole::Manager)->create();
        Product::factory()->for($store)->create(['title' => 'Laptop Pro', 'price' => 2500000, 'stock' => 7, 'is_published' => true]);
        Invoice::factory()->for($store)->create(['total_amount' => 500000, 'customer_name' => 'Nima Buyer']);
        Invoice::factory()->buy()->for($store)->create(['total_amount' => 200000]);

        $response = $this->actingAs($admin)->get(route('admin.stores.show', $store));

        $response->assertOk()
            ->assertSee('Alpha Market')
            ->assertSee('ویژه')
            ->assertSee('Sara Ahmadi')
            ->assertSee('09121234567')
            ->assertSee('sara@example.com')
            ->assertSee('Reza Karimi')
            ->assertSee('مدیر فروشگاه')
            ->assertSee('Laptop Pro')
            ->assertSee('Nima Buyer')
            ->assertSee('500,000')
            ->assertSee('200,000')
            ->assertSee('300,000');

        $response->assertViewHas('profit', fn ($profit): bool => (float) $profit === 300000.0);
    }

    public function test_only_admin_can_view_store_details(): void
    {
        $store = Store::factory()->create();
        $seller = User::factory()->seller($store)->create();
        $customer = User::factory()->customer()->create();

        $this->actingAs($seller)
            ->get(route('admin.stores.show', $store))
            ->assertForbidden();

        $this->actingAs($customer)
            ->get(route('admin.stores.show', $store))
            ->assertForbidden();

        $this->post('/logout');

        $this->get(route('admin.stores.show', $store))
            ->assertRedirect(route('login'));
    }

    public function test_admin_can_change_the_store_site_address(): void
    {
        $admin = User::factory()->admin()->create();
        $store = Store::factory()->create(['slug' => 'old-shop']);

        $this->actingAs($admin)
            ->get(route('admin.stores.show', $store))
            ->assertOk()
            ->assertSee('تغییر نشانی سایت')
            ->assertSee('href="'.route('shop.show', $store).'"', false);

        $this->actingAs($admin)
            ->patch(route('admin.stores.slug.update', $store), ['slug' => '  My-New-Shop '])
            ->assertRedirect(route('admin.stores.show', $store))
            ->assertSessionHasNoErrors();

        $this->assertSame('my-new-shop', $store->fresh()->slug);
        $this->get('/my-new-shop')->assertOk();
    }

    public function test_store_site_address_must_be_valid_unique_and_not_reserved(): void
    {
        $admin = User::factory()->admin()->create();
        $store = Store::factory()->create(['slug' => 'my-shop']);
        Store::factory()->create(['slug' => 'taken-shop']);

        $this->actingAs($admin)
            ->patch(route('admin.stores.slug.update', $store), ['slug' => 'admin'])
            ->assertSessionHasErrors('slug');

        $this->actingAs($admin)
            ->patch(route('admin.stores.slug.update', $store), ['slug' => 'taken-shop'])
            ->assertSessionHasErrors('slug');

        $this->actingAs($admin)
            ->patch(route('admin.stores.slug.update', $store), ['slug' => 'bad slug!'])
            ->assertSessionHasErrors('slug');

        $this->actingAs($admin)
            ->patch(route('admin.stores.slug.update', $store), ['slug' => ''])
            ->assertSessionHasErrors('slug');

        $this->assertSame('my-shop', $store->fresh()->slug);
    }

    public function test_only_admin_can_change_the_store_site_address(): void
    {
        $store = Store::factory()->create(['slug' => 'my-shop']);
        $seller = User::factory()->seller($store)->create();
        $customer = User::factory()->customer()->create();

        $this->actingAs($seller)
            ->patch(route('admin.stores.slug.update', $store), ['slug' => 'seller-shop'])
            ->assertForbidden();

        $this->actingAs($customer)
            ->patch(route('admin.stores.slug.update', $store), ['slug' => 'customer-shop'])
            ->assertForbidden();

        $this->assertSame('my-shop', $store->fresh()->slug);
    }

    public function test_admin_can_suspend_a_store_and_its_seller_is_then_blocked(): void
    {
        $admin = User::factory()->admin()->create();
        $store = Store::factory()->create();
        $seller = User::factory()->seller($store)->create();

        $response = $this->actingAs($admin)->patch(route('admin.stores.status.update', $store), [
            'status' => 'suspended',
            'reason' => 'فعالیت مشکوک',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $response->assertSessionHasNoErrors();
        $this->assertSame(StoreStatus::Suspended, $store->fresh()->status);
        $this->assertDatabaseHas('audit_logs', ['action' => 'store.status.updated', 'store_id' => $store->id]);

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
                'store' => 'این فروشگاه فاکتور دارد و حذف نمی‌شود، چون سابقه حسابداری باید حفظ شود.',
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
            ->delete(route('admin.stores.destroy', $store), ['reason' => 'درخواست فروشنده'])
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
