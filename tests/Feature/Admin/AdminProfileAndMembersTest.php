<?php

namespace Tests\Feature\Admin;

use App\Enums\StoreRole;
use App\Models\AuditLog;
use App\Models\Store;
use App\Models\StoreMembership;
use App\Models\User;
use App\Support\JalaliDate;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminProfileAndMembersTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_update_own_profile_and_password(): void
    {
        $admin = User::factory()->admin()->create([
            'name' => 'Old Name',
            'email' => 'old@example.com',
            'phone' => '09120000000',
        ]);

        $this->actingAs($admin)
            ->put(route('admin.profile.update'), [
                'name' => 'New Name',
                'email' => 'new@example.com',
                'phone' => '09121112233',
                'current_password' => 'password',
                'password' => 'NewPassword123!',
                'password_confirmation' => 'NewPassword123!',
            ])
            ->assertRedirect(route('admin.profile.show'))
            ->assertSessionHasNoErrors();

        $admin->refresh();

        $this->assertSame('New Name', $admin->name);
        $this->assertSame('new@example.com', $admin->email);
        $this->assertSame('09121112233', $admin->phone);
        $this->assertTrue(Hash::check('NewPassword123!', $admin->password));
        $this->assertDatabaseHas('audit_logs', [
            'actor_id' => $admin->id,
            'action' => 'admin.profile.updated',
        ]);

        $this->actingAs($admin)
            ->put(route('admin.profile.update'), [
                'name' => 'New Name',
                'email' => 'new@example.com',
                'phone' => '09121112233',
                'current_password' => 'wrong-password',
                'password' => 'AnotherPassword123!',
                'password_confirmation' => 'AnotherPassword123!',
            ])
            ->assertSessionHasErrors('current_password');
    }

    public function test_admin_can_suspend_and_reactivate_a_store_member(): void
    {
        $admin = User::factory()->admin()->create();
        $store = Store::factory()->pro()->create();
        $owner = User::factory()->seller($store)->create();
        $manager = User::factory()->customer()->create();
        $membership = StoreMembership::factory()->for($store)->for($manager)->role(StoreRole::Manager)->create();

        $this->actingAs($admin)
            ->patch(route('admin.stores.members.suspend', [$store, $membership]))
            ->assertRedirect(route('admin.stores.show', $store));

        $this->assertNotNull($manager->fresh()->suspended_at);
        $this->assertDatabaseHas('audit_logs', [
            'store_id' => $store->id,
            'actor_id' => $admin->id,
            'action' => 'member.suspended',
        ]);

        $this->post('/logout');
        $this->post('/login', ['email' => $manager->email, 'password' => 'password'])
            ->assertForbidden();
        $this->assertGuest();

        $this->actingAs($admin)
            ->patch(route('admin.stores.members.suspend', [$store, $membership]))
            ->assertRedirect(route('admin.stores.show', $store));

        $this->assertNull($manager->fresh()->suspended_at);
        $this->assertDatabaseHas('audit_logs', ['action' => 'member.activated']);
        $this->assertNotNull($owner->fresh());
    }

    public function test_admin_can_force_password_change_and_member_changes_it_on_next_login(): void
    {
        $admin = User::factory()->admin()->create();
        $store = Store::factory()->create();
        $seller = User::factory()->seller($store)->create();
        $membership = $store->memberFor($seller);

        $this->actingAs($admin)
            ->patch(route('admin.stores.members.force-password', [$store, $membership]))
            ->assertRedirect(route('admin.stores.show', $store));

        $this->assertTrue($seller->fresh()->mustChangePassword());
        $this->assertDatabaseHas('audit_logs', ['action' => 'member.password_forced']);

        $this->post('/logout');
        $this->post('/login', ['email' => $seller->email, 'password' => 'password'])
            ->assertRedirect(route('password.change.edit'));

        $this->get(route('seller.dashboard'))->assertRedirect(route('password.change.edit'));

        $this->put(route('password.change.update'), [
            'current_password' => 'password',
            'password' => 'NewPassword123!',
            'password_confirmation' => 'NewPassword123!',
        ])->assertRedirect(route('seller.dashboard'));

        $this->assertFalse($seller->fresh()->mustChangePassword());
        $this->assertTrue(Hash::check('NewPassword123!', $seller->fresh()->password));
        $this->assertDatabaseHas('audit_logs', [
            'actor_id' => $seller->id,
            'action' => 'user.password.changed',
        ]);

        $this->get(route('seller.dashboard'))->assertOk();
    }

    public function test_store_details_show_last_login_store_count_and_seller_changes(): void
    {
        $admin = User::factory()->admin()->create();
        $store = Store::factory()->create(['name' => 'Alpha Market']);
        $seller = User::factory()->seller($store)->create([
            'name' => 'Sara Seller',
            'last_login_at' => now()->setDate(2026, 12, 10)->setTime(9, 30),
        ]);

        AuditLog::query()->create([
            'store_id' => $store->id,
            'actor_id' => $seller->id,
            'action' => 'member.added',
            'subject_type' => StoreMembership::class,
            'subject_id' => 1,
            'meta' => ['role' => StoreRole::Manager->value],
        ]);

        $response = $this->actingAs($admin)->get(route('admin.stores.show', $store));

        $response->assertOk()
            ->assertSee('آخرین ورود')
            ->assertSee(JalaliDate::format(now()->setDate(2026, 12, 10)->setTime(9, 30), '{Y}/{m}/{d} {H}:{i}'))
            ->assertSee('تعداد فروشگاه‌های عضو شده')
            ->assertSee('تغییرات فروشنده')
            ->assertSee('Sara Seller')
            ->assertSee('افزودن عضو')
            ->assertSee('مدیر فروشگاه')
            ->assertSee('تعلیق حساب')
            ->assertSee('اجبار به تغییر رمز عبور');
    }
}
