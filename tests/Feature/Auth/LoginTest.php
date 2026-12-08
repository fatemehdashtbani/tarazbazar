<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LoginTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_login_and_access_admin_dashboard(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->post('/login', [
            'email' => $admin->email,
            'password' => 'password',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($admin);

        $this->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Admin dashboard');
    }

    public function test_seller_can_login_and_access_seller_dashboard(): void
    {
        $seller = User::factory()->seller()->create();

        $response = $this->post('/login', [
            'email' => $seller->email,
            'password' => 'password',
        ]);

        $response->assertRedirect(route('seller.dashboard'));
        $this->assertAuthenticatedAs($seller);

        $this->get(route('seller.dashboard'))
            ->assertOk()
            ->assertSee('Seller dashboard');
    }

    public function test_customer_can_login_and_access_storefront(): void
    {
        $customer = User::factory()->customer()->create();

        $response = $this->post('/login', [
            'email' => $customer->email,
            'password' => 'password',
        ]);

        $response->assertRedirect(route('storefront'));
        $this->assertAuthenticatedAs($customer);

        $this->get(route('storefront'))
            ->assertOk()
            ->assertSee('Storefront');
    }

    public function test_suspended_seller_cannot_login(): void
    {
        $seller = User::factory()->suspendedSeller()->create();

        $response = $this->post('/login', [
            'email' => $seller->email,
            'password' => 'password',
        ]);

        $response->assertForbidden();
        $this->assertGuest();
    }

    public function test_invalid_credentials_are_rejected(): void
    {
        $user = User::factory()->customer()->create();

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'incorrect-password',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_authenticated_user_can_logout(): void
    {
        $customer = User::factory()->customer()->create();

        $response = $this->actingAs($customer)->post('/logout');

        $response->assertRedirect('/');
        $this->assertGuest();
    }
}
