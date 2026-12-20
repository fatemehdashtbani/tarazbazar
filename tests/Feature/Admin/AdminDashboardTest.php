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
            $store = $stores->getCollection()->firstWhere('id', $activeStore->id);

            return $store->products_count === 3 && $store->invoices_count === 2;
        });
    }

    public function test_admin_can_filter_stores_by_name_plan_and_status(): void
    {
        $admin = User::factory()->admin()->create();
        Store::factory()->create(['name' => 'Alpha Market']);
        Store::factory()->pro()->create(['name' => 'Beta Boutique']);
        Store::factory()->suspended()->create(['name' => 'Gamma Shop']);

        $this->actingAs($admin)
            ->get(route('admin.dashboard', ['q' => 'Beta']))
            ->assertOk()
            ->assertSee('Beta Boutique')
            ->assertViewHas('stores', fn ($stores): bool => $stores->total() === 1
                && $stores->first()->name === 'Beta Boutique');

        $this->actingAs($admin)
            ->get(route('admin.dashboard', ['plan' => 'pro']))
            ->assertOk()
            ->assertSee('Beta Boutique')
            ->assertViewHas('stores', fn ($stores): bool => $stores->total() === 1
                && $stores->first()->name === 'Beta Boutique');

        $this->actingAs($admin)
            ->get(route('admin.dashboard', ['status' => 'suspended']))
            ->assertOk()
            ->assertSee('Gamma Shop')
            ->assertViewHas('stores', fn ($stores): bool => $stores->total() === 1
                && $stores->first()->name === 'Gamma Shop');

        $this->actingAs($admin)
            ->get(route('admin.dashboard', ['q' => 'No Such Store']))
            ->assertOk()
            ->assertSee('فروشگاهی با این فیلتر پیدا نشد.')
            ->assertViewHas('stores', fn ($stores): bool => $stores->total() === 0);

        $this->actingAs($admin)
            ->get(route('admin.dashboard', ['plan' => 'gold', 'status' => 'blocked']))
            ->assertOk()
            ->assertSee('Alpha Market')
            ->assertSee('Beta Boutique')
            ->assertSee('Gamma Shop')
            ->assertViewHas('stores', fn ($stores): bool => $stores->total() === 3);
    }

    public function test_admin_dashboard_shows_ten_stores_per_page(): void
    {
        $admin = User::factory()->admin()->create();
        Store::factory()->count(11)->create();

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertViewHas('stores', fn ($stores): bool => $stores->count() === 10 && $stores->total() === 11)
            ->assertViewHas('stats', fn (array $stats): bool => $stats['stores'] === 11);

        $this->actingAs($admin)
            ->get(route('admin.dashboard', ['page' => 2]))
            ->assertOk()
            ->assertViewHas('stores', fn ($stores): bool => $stores->count() === 1 && $stores->currentPage() === 2);
    }

    public function test_admin_dashboard_shows_each_store_sales_and_keeps_visit_links_in_details(): void
    {
        $admin = User::factory()->admin()->create();
        $activeStore = Store::factory()->create(['name' => 'Alpha Market']);
        Invoice::factory()->count(2)->for($activeStore)->create(['total_amount' => 150000]);
        Invoice::factory()->buy()->for($activeStore)->create(['total_amount' => 999000]);
        $suspendedStore = Store::factory()->suspended()->create(['name' => 'Gamma Shop']);

        $response = $this->actingAs($admin)->get(route('admin.dashboard'));

        $response->assertOk()
            ->assertSee('فروش کل سایت ها')
            ->assertSee('مشاهده سایت اصلی')
            ->assertSee('300,000')
            ->assertSee('جزئیات فروشگاه')
            ->assertSee('href="'.route('admin.stores.show', $activeStore).'"', false)
            ->assertDontSee('href="'.route('shop.show', $activeStore).'"', false)
            ->assertDontSee('href="'.route('shop.show', $suspendedStore).'"', false)
            ->assertDontSee('ورود به پنل این فروشگاه');

        $response->assertViewHas('stores', function ($stores) use ($activeStore): bool {
            $store = $stores->firstWhere('id', $activeStore->id);

            return (float) $store->sales_total === 300000.0;
        });
    }

    public function test_admin_can_filter_sales_by_date_range(): void
    {
        $admin = User::factory()->admin()->create();
        $store = Store::factory()->create();
        Invoice::factory()->for($store)->create([
            'total_amount' => 100000,
            'created_at' => now()->subMonths(2),
        ]);
        Invoice::factory()->for($store)->create(['total_amount' => 400000]);
        Invoice::factory()->buy()->for($store)->create(['total_amount' => 900000]);

        $this->actingAs($admin)
            ->get(route('admin.dashboard', ['range' => 'today']))
            ->assertOk()
            ->assertSee('بازه: امروز')
            ->assertViewHas('stats', fn (array $stats): bool => (float) $stats['revenue'] === 400000.0)
            ->assertViewHas('stores', fn ($stores): bool => (float) $stores->firstWhere('id', $store->id)->sales_total === 400000.0);

        $this->actingAs($admin)
            ->get(route('admin.dashboard', ['range' => 'month']))
            ->assertOk()
            ->assertViewHas('stats', fn (array $stats): bool => (float) $stats['revenue'] === 400000.0);

        $this->actingAs($admin)
            ->get(route('admin.dashboard', ['range' => 'gold']))
            ->assertOk()
            ->assertViewHas('stats', fn (array $stats): bool => (float) $stats['revenue'] === 500000.0);

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertViewHas('stats', fn (array $stats): bool => (float) $stats['revenue'] === 500000.0);
    }

    public function test_delete_button_asks_for_confirmation_with_reason_modal(): void
    {
        $admin = User::factory()->admin()->create();
        Store::factory()->create();

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('data-confirm-open', false)
            ->assertSee('confirm-modal', false)
            ->assertSee('دلیل حذف');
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
