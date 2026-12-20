<?php

namespace Tests\Feature\Admin;

use App\Models\AuditLog;
use App\Models\Store;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminSystemTest extends TestCase
{
    use RefreshDatabase;

    public function test_system_page_shows_database_storage_version_and_tools(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get(route('admin.system.index'))
            ->assertOk()
            ->assertSee('سلامت سیستم و ابزارهای عملیاتی')
            ->assertSee('v'.config('app.version'))
            ->assertSee('PostgreSQL')
            ->assertSee('متصل')
            ->assertSee('فضای ذخیره‌سازی تصاویر محصولات')
            ->assertSee('storage/app/public')
            ->assertSee('optimize:clear')
            ->assertSee('اجرای بکاپ')
            ->assertSee('بکاپ‌های اخیر');
    }

    public function test_admin_can_clear_cache_and_run_backup(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->post(route('admin.system.cache-clear'))
            ->assertRedirect(route('admin.system.index'))
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('audit_logs', ['action' => 'system.cache_cleared', 'actor_id' => $admin->id]);

        $this->actingAs($admin)
            ->post(route('admin.system.backup'))
            ->assertRedirect(route('admin.system.index'))
            ->assertSessionHasNoErrors();

        $log = AuditLog::query()->where('action', 'system.backup_run')->latest('id')->firstOrFail();
        $filename = $log->meta['filename'];
        $path = storage_path('app/backups/'.$filename);

        $this->assertFileExists($path);

        @unlink($path);
    }

    public function test_only_admin_can_access_system_and_plan_management(): void
    {
        $store = Store::factory()->create();
        $seller = User::factory()->seller($store)->create();
        $customer = User::factory()->customer()->create();

        foreach ([$seller, $customer] as $user) {
            $this->actingAs($user)->get(route('admin.system.index'))->assertForbidden();
            $this->actingAs($user)->get(route('admin.plans.index'))->assertForbidden();
            $this->actingAs($user)->get(route('admin.audit-logs.index'))->assertForbidden();
            $this->actingAs($user)->get(route('admin.testimonials.index'))->assertForbidden();
            $this->actingAs($user)->get(route('admin.support-tickets.index'))->assertForbidden();
        }
    }
}
