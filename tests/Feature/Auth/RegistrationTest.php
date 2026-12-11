<?php

namespace Tests\Feature\Auth;

use App\Enums\StorePlan;
use App\Enums\StoreStatus;
use App\Enums\UserRole;
use App\Models\Store;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_view_the_registration_page(): void
    {
        $this->get(route('register'))
            ->assertOk()
            ->assertSee('ثبت‌نام فروشنده')
            ->assertSee('نام فروشگاه')
            ->assertSee('lang="fa"', false)
            ->assertSee('dir="rtl"', false);
    }

    public function test_login_page_links_to_registration(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee('ثبت‌نام فروشنده')
            ->assertSee(route('register'), false);
    }

    public function test_guest_can_register_as_a_seller(): void
    {
        $response = $this->post(route('register.store'), [
            'name' => 'مریم رضایی',
            'email' => 'maryam@example.com',
            'password' => 'secret-password',
            'password_confirmation' => 'secret-password',
            'store_name' => 'Taraz Textiles',
        ]);

        $response->assertRedirect(route('seller.dashboard'));
        $response->assertSessionHasNoErrors();
        $this->assertAuthenticated();

        $user = User::where('email', 'maryam@example.com')->sole();

        $this->assertSame(UserRole::Seller, $user->role);
        $this->assertTrue(Hash::check('secret-password', $user->password));

        $store = $user->store;

        $this->assertSame('Taraz Textiles', $store->name);
        $this->assertSame('taraz-textiles', $store->slug);
        $this->assertSame(StorePlan::Free, $store->plan);
        $this->assertSame(StoreStatus::Active, $store->status);

        $this->get(route('seller.dashboard'))->assertOk();
    }

    public function test_each_registered_store_gets_a_unique_slug(): void
    {
        $this->post(route('register.store'), [
            'name' => 'First seller',
            'email' => 'first@example.com',
            'password' => 'secret-password',
            'password_confirmation' => 'secret-password',
            'store_name' => 'Taraz Textiles',
        ])->assertRedirect(route('seller.dashboard'));

        $this->post('/logout');

        $this->post(route('register.store'), [
            'name' => 'Second seller',
            'email' => 'second@example.com',
            'password' => 'secret-password',
            'password_confirmation' => 'secret-password',
            'store_name' => 'Taraz Textiles',
        ])->assertRedirect(route('seller.dashboard'));

        $this->assertSame(
            ['taraz-textiles', 'taraz-textiles-2'],
            Store::orderBy('id')->pluck('slug')->all(),
        );
    }

    public function test_registration_rejects_a_duplicate_email(): void
    {
        User::factory()->create(['email' => 'taken@example.com']);

        $response = $this->post(route('register.store'), [
            'name' => 'مریم رضایی',
            'email' => 'taken@example.com',
            'password' => 'secret-password',
            'password_confirmation' => 'secret-password',
            'store_name' => 'Taraz Textiles',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertGuest();
        $this->assertDatabaseCount('stores', 0);
        $this->assertDatabaseCount('users', 1);
    }

    public function test_registration_requires_a_store_name(): void
    {
        $response = $this->post(route('register.store'), [
            'name' => 'مریم رضایی',
            'email' => 'maryam@example.com',
            'password' => 'secret-password',
            'password_confirmation' => 'secret-password',
        ]);

        $response->assertSessionHasErrors('store_name');
        $this->assertGuest();
        $this->assertDatabaseCount('stores', 0);
        $this->assertDatabaseCount('users', 0);
    }

    public function test_password_must_be_confirmed(): void
    {
        $response = $this->post(route('register.store'), [
            'name' => 'مریم رضایی',
            'email' => 'maryam@example.com',
            'password' => 'secret-password',
            'password_confirmation' => 'different-password',
            'store_name' => 'Taraz Textiles',
        ]);

        $response->assertSessionHasErrors('password');
        $this->assertGuest();
        $this->assertDatabaseCount('users', 0);
        $this->assertDatabaseCount('stores', 0);
    }
}
