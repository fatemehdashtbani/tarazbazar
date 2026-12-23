<?php

namespace Tests\Feature\Admin;

use App\Enums\AdminPermission;
use App\Models\Store;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminPermissionsTest extends TestCase
{
    use RefreshDatabase;

    public function test_super_admin_can_create_a_limited_admin_with_selected_permissions(): void
    {
        $super = User::factory()->admin()->create();

        $this->actingAs($super)
            ->post(route('admin.admins.store'), [
                'name' => 'Limited Admin',
                'phone' => '09121112233',
                'email' => 'limited@example.com',
                'password' => 'Password123!',
                'password_confirmation' => 'Password123!',
                'access_level' => 'limited',
                'permissions' => ['support', 'reports'],
            ])
            ->assertRedirect(route('admin.admins.index'))
            ->assertSessionHasNoErrors();

        $limited = User::query()->where('email', 'limited@example.com')->firstOrFail();

        $this->assertFalse($limited->isSuperAdmin());
        $this->assertSame(['support', 'reports'], $limited->admin_permissions);
        $this->assertTrue($limited->hasAdminPermission(AdminPermission::Support));
        $this->assertTrue($limited->hasAdminPermission(AdminPermission::Reports));
        $this->assertFalse($limited->hasAdminPermission(AdminPermission::Stores));
    }

    public function test_limited_admin_can_only_open_permitted_sections(): void
    {
        $store = Store::factory()->create();
        $limited = User::factory()->admin()->create([
            'is_super_admin' => false,
            'admin_permissions' => ['reports', 'notifications'],
        ]);

        $this->actingAs($limited)->get(route('admin.dashboard'))->assertOk();
        $this->actingAs($limited)->get(route('admin.reports.index'))->assertOk();
        $this->actingAs($limited)->get(route('admin.notifications.index'))->assertOk();
        $this->actingAs($limited)->get(route('admin.profile.show'))->assertOk();

        $this->actingAs($limited)->get(route('admin.stores.show', $store))->assertForbidden();
        $this->actingAs($limited)->patch(route('admin.stores.status.update', $store), ['status' => 'suspended', 'reason' => 'x'])->assertForbidden();
        $this->actingAs($limited)->get(route('admin.support-tickets.index'))->assertForbidden();
        $this->actingAs($limited)->get(route('admin.plans.index'))->assertForbidden();
        $this->actingAs($limited)->get(route('admin.audit-logs.index'))->assertForbidden();
        $this->actingAs($limited)->get(route('admin.testimonials.index'))->assertForbidden();
        $this->actingAs($limited)->get(route('admin.system.index'))->assertForbidden();

        $this->actingAs($limited)->get(route('admin.admins.index'))->assertForbidden();
        $this->actingAs($limited)->get(route('admin.admins.edit', User::factory()->admin()->create()))->assertForbidden();
    }

    public function test_sidebar_hides_sections_without_permission(): void
    {
        $limited = User::factory()->admin()->create([
            'is_super_admin' => false,
            'admin_permissions' => ['support'],
        ]);

        $this->actingAs($limited)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('تیکت‌های پشتیبانی')
            ->assertDontSee('گزارش مالی')
            ->assertDontSee('مدیران و فعالیت‌ها')
            ->assertDontSee('گزارش رویدادها')
            ->assertDontSee('سلامت سیستم');

        $this->actingAs($limited)
            ->get(route('admin.support-tickets.index'))
            ->assertOk()
            ->assertSee('تیکت‌های پشتیبانی');
    }

    public function test_limited_admin_needs_at_least_one_permission_and_cannot_access_admin_management(): void
    {
        $super = User::factory()->admin()->create();

        $this->actingAs($super)
            ->post(route('admin.admins.store'), [
                'name' => 'Empty Limited',
                'phone' => '09121112233',
                'email' => 'empty@example.com',
                'password' => 'Password123!',
                'password_confirmation' => 'Password123!',
                'access_level' => 'limited',
                'permissions' => [],
            ])
            ->assertSessionHasErrors('permissions');

        $this->actingAs($super)
            ->put(route('admin.admins.update', $super), [
                'name' => $super->name,
                'phone' => $super->phone ?? '09121112233',
                'email' => $super->email,
                'access_level' => 'limited',
                'permissions' => ['stores'],
            ])
            ->assertSessionHasErrors('access_level');

        $limited = User::factory()->admin()->create([
            'is_super_admin' => false,
            'admin_permissions' => ['stores'],
        ]);

        $this->actingAs($limited)->get(route('admin.admins.index'))->assertForbidden();
        $this->actingAs($super)->get(route('admin.admins.index'))->assertOk()->assertSee('دسترسی محدود');
    }

    public function test_super_admin_can_change_permissions_of_another_admin(): void
    {
        $super = User::factory()->admin()->create();
        $target = User::factory()->admin()->create();

        $this->actingAs($super)
            ->put(route('admin.admins.update', $target), [
                'name' => $target->name,
                'phone' => '09121112233',
                'email' => $target->email,
                'access_level' => 'limited',
                'permissions' => ['plans', 'audit_logs'],
            ])
            ->assertRedirect(route('admin.admins.show', $target))
            ->assertSessionHasNoErrors();

        $target->refresh();
        $this->assertFalse($target->isSuperAdmin());
        $this->assertSame(['plans', 'audit_logs'], $target->admin_permissions);
        $this->assertDatabaseHas('audit_logs', [
            'actor_id' => $super->id,
            'action' => 'admin.updated',
            'subject_id' => $target->id,
        ]);
    }
}
