<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login_from_admin_dashboard(): void
    {
        $this->get(route('admin.dashboard'))
            ->assertRedirect(route('login'));
    }

    public function test_admin_cannot_access_seller_dashboard(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get(route('seller.dashboard'))
            ->assertForbidden();
    }

    public function test_admin_cannot_access_storefront(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get(route('storefront'))
            ->assertForbidden();
    }

    public function test_seller_cannot_access_admin_dashboard(): void
    {
        $seller = User::factory()->seller()->create();

        $this->actingAs($seller)
            ->get(route('admin.dashboard'))
            ->assertForbidden();
    }

    public function test_seller_cannot_access_storefront(): void
    {
        $seller = User::factory()->seller()->create();

        $this->actingAs($seller)
            ->get(route('storefront'))
            ->assertForbidden();
    }

    public function test_customer_cannot_access_admin_dashboard(): void
    {
        $customer = User::factory()->customer()->create();

        $this->actingAs($customer)
            ->get(route('admin.dashboard'))
            ->assertForbidden();
    }

    public function test_customer_cannot_access_seller_dashboard(): void
    {
        $customer = User::factory()->customer()->create();

        $this->actingAs($customer)
            ->get(route('seller.dashboard'))
            ->assertForbidden();
    }

    public function test_suspended_seller_cannot_access_seller_dashboard(): void
    {
        $seller = User::factory()->suspendedSeller()->create();

        $this->actingAs($seller)
            ->get(route('seller.dashboard'))
            ->assertForbidden();
    }
}
