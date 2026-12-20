<?php

namespace Tests\Feature\Admin;

use App\Enums\UserRole;
use App\Models\Store;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminUserManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_view_own_profile_with_activity(): void
    {
        $admin = User::factory()->admin()->create([
            'name' => 'Ali Admin',
            'email' => 'ali@example.com',
            'phone' => '09121234567',
        ]);
        $store = Store::factory()->create(['name' => 'Alpha Market']);

        $this->actingAs($admin)
            ->patch(route('admin.stores.status.update', $store), ['status' => 'suspended', 'reason' => 'تخلف از قوانین'])
            ->assertRedirect(route('admin.dashboard'));

        $this->actingAs($admin)
            ->get(route('admin.profile.show'))
            ->assertOk()
            ->assertSee('پروفایل من')
            ->assertSee('Ali Admin')
            ->assertSee('ali@example.com')
            ->assertSee('09121234567')
            ->assertSee('تغییر وضعیت فروشگاه')
            ->assertSee('Alpha Market')
            ->assertSee('از فعال به تعلیق‌شده');
    }

    public function test_admin_can_create_a_new_admin_who_can_use_the_admin_panel(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->post(route('admin.admins.store'), [
                'name' => 'New Admin',
                'phone' => '09121112233',
                'email' => 'new-admin@example.com',
                'password' => 'Password123!',
                'password_confirmation' => 'Password123!',
            ])
            ->assertRedirect(route('admin.admins.index'))
            ->assertSessionHasNoErrors();

        $newAdmin = User::query()->where('email', 'new-admin@example.com')->firstOrFail();

        $this->assertSame(UserRole::Admin, $newAdmin->role);
        $this->assertNull($newAdmin->store_id);
        $this->assertDatabaseHas('audit_logs', [
            'actor_id' => $admin->id,
            'action' => 'admin.created',
            'subject_type' => User::class,
            'subject_id' => $newAdmin->id,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.admins.index'))
            ->assertOk()
            ->assertSee('New Admin')
            ->assertSee('new-admin@example.com')
            ->assertSee('افزودن مدیر جدید');

        $this->post('/logout');
        $this->post('/login', [
            'email' => 'new-admin@example.com',
            'password' => 'Password123!',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($newAdmin);

        $this->get(route('admin.dashboard'))->assertOk();
    }

    public function test_new_admin_requires_valid_unique_details(): void
    {
        $admin = User::factory()->admin()->create(['email' => 'taken@example.com']);

        $this->actingAs($admin)
            ->post(route('admin.admins.store'), [
                'name' => '',
                'phone' => '123',
                'email' => 'taken@example.com',
                'password' => 'short',
                'password_confirmation' => 'different',
            ])
            ->assertSessionHasErrors(['name', 'phone', 'email', 'password']);

        $this->assertSame(1, User::query()->where('role', UserRole::Admin)->count());
    }

    public function test_admin_can_see_another_admins_activity(): void
    {
        $admin = User::factory()->admin()->create();
        $other = User::factory()->admin()->create(['name' => 'Other Admin']);
        $store = Store::factory()->create(['name' => 'Alpha Market']);
        $seller = User::factory()->seller($store)->create();

        $this->actingAs($other)
            ->patch(route('admin.stores.status.update', $store), ['status' => 'suspended', 'reason' => 'بررسی نشده']);

        $this->actingAs($admin)
            ->get(route('admin.admins.show', $other))
            ->assertOk()
            ->assertSee('Other Admin')
            ->assertSee('تغییر وضعیت فروشگاه')
            ->assertSee('Alpha Market');

        $this->actingAs($admin)
            ->get(route('admin.admins.show', $seller))
            ->assertNotFound();
    }

    public function test_admin_store_actions_are_recorded_in_the_activity_log(): void
    {
        $admin = User::factory()->admin()->create();
        $store = Store::factory()->create(['name' => 'Alpha Market', 'slug' => 'alpha-market']);

        $this->actingAs($admin)->patch(route('admin.stores.status.update', $store), ['status' => 'suspended', 'reason' => 'دلیل تست']);
        $this->actingAs($admin)->patch(route('admin.stores.plan.update', $store), ['plan' => 'pro']);
        $this->actingAs($admin)->patch(route('admin.stores.slug.update', $store), ['slug' => 'renamed-shop']);

        $this->assertDatabaseHas('audit_logs', ['actor_id' => $admin->id, 'store_id' => $store->id, 'action' => 'store.status.updated']);
        $this->assertDatabaseHas('audit_logs', ['actor_id' => $admin->id, 'store_id' => $store->id, 'action' => 'store.plan.updated']);
        $this->assertDatabaseHas('audit_logs', ['actor_id' => $admin->id, 'store_id' => $store->id, 'action' => 'store.slug.updated']);

        $this->actingAs($admin)
            ->delete(route('admin.stores.destroy', $store), ['reason' => 'حذف تستی'])
            ->assertRedirect(route('admin.dashboard'));

        $this->assertDatabaseHas('audit_logs', [
            'actor_id' => $admin->id,
            'store_id' => null,
            'action' => 'store.deleted',
        ]);
    }

    public function test_only_admins_can_manage_admins_or_view_profiles(): void
    {
        $store = Store::factory()->create();
        $seller = User::factory()->seller($store)->create();
        $customer = User::factory()->customer()->create();
        $otherAdmin = User::factory()->admin()->create();

        foreach ([$seller, $customer] as $user) {
            $this->actingAs($user)->get(route('admin.profile.show'))->assertForbidden();
            $this->actingAs($user)->get(route('admin.admins.index'))->assertForbidden();
            $this->actingAs($user)->post(route('admin.admins.store'), [])->assertForbidden();
            $this->actingAs($user)->get(route('admin.admins.show', $otherAdmin))->assertForbidden();
        }

        $this->post('/logout');
        $this->get(route('admin.profile.show'))->assertRedirect(route('login'));
    }
}
