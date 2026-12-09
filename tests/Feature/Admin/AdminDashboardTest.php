<?php

namespace Tests\Feature\Admin;

use App\Models\Invoice;
use App\Models\Product;
use App\Models\Store;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_see_all_stores_with_counts_on_the_dashboard(): void
    {
        $admin = User::factory()->admin()->create();
        $activeStore = Store::factory()->create(['name' => 'Alpha Market']);
        Product::factory()->count(3)->for($activeStore)->create();
        Invoice::factory()->count(2)->for($activeStore)->create();
        Store::factory()->pro()->suspended()->create(['name' => 'Beta Boutique']);

        $response = $this->actingAs($admin)->get(route('admin.dashboard'));

        $response->assertOk()
            ->assertSee('داشبورد مدیریت')
            ->assertSee('Alpha Market')
            ->assertSee('Beta Boutique')
            ->assertSee('رایگان')
            ->assertSee('ویژه')
            ->assertSee('تعلیق‌شده');

        $response->assertViewHas('stores', function ($stores) use ($activeStore): bool {
            $store = $stores->firstWhere('id', $activeStore->id);

            return $store->products_count === 3 && $store->invoices_count === 2;
        });
    }

    public function test_admin_dashboard_shows_platform_totals(): void
    {
        $admin = User::factory()->admin()->create();
        Store::factory()->count(2)->create();
        Store::factory()->pro()->create();

        $response = $this->actingAs($admin)->get(route('admin.dashboard'));

        $response->assertViewHas('stats', function (array $stats): bool {
            return $stats['stores'] === 3
                && $stats['active'] === 3
                && $stats['pro'] === 1;
        });
    }
}
