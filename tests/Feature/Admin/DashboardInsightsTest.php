<?php

namespace Tests\Feature\Admin;

use App\Models\Invoice;
use App\Models\Product;
use App\Models\Store;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardInsightsTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_shows_daily_and_monthly_sales_chart_data(): void
    {
        $admin = User::factory()->admin()->create();
        $store = Store::factory()->create();
        Invoice::factory()->for($store)->create(['total_amount' => 100000]);
        Invoice::factory()->for($store)->create(['total_amount' => 50000]);
        Invoice::factory()->buy()->for($store)->create(['total_amount' => 900000]);
        Invoice::factory()->for($store)->create([
            'total_amount' => 70000,
            'created_at' => now()->subMonths(2),
        ]);

        $daily = $this->actingAs($admin)->get(route('admin.dashboard'));

        $daily->assertOk()
            ->assertSee('نمودار فروش')
            ->assertSee('روزانه')
            ->assertSee('ماهانه')
            ->assertSee('<svg', false)
            ->assertViewHas('chartMode', 'daily')
            ->assertViewHas('salesChart', function (array $chart): bool {
                return $chart['mode'] === 'daily'
                    && count($chart['labels']) === 14
                    && count($chart['values']) === 14
                    && (float) $chart['values'][13] === 150000.0;
            });

        $monthly = $this->actingAs($admin)->get(route('admin.dashboard', ['chart' => 'monthly']));

        $monthly->assertOk()
            ->assertViewHas('chartMode', 'monthly')
            ->assertViewHas('salesChart', function (array $chart): bool {
                return $chart['mode'] === 'monthly'
                    && count($chart['labels']) === 12
                    && (float) array_sum($chart['values']) === 220000.0
                    && (float) $chart['values'][11] === 150000.0;
            });

        $this->actingAs($admin)
            ->get(route('admin.dashboard', ['chart' => 'invalid']))
            ->assertOk()
            ->assertViewHas('chartMode', 'daily');
    }

    public function test_dashboard_shows_latest_invoices_from_all_stores(): void
    {
        $admin = User::factory()->admin()->create();
        $alpha = Store::factory()->create(['name' => 'Alpha Market']);
        $beta = Store::factory()->create(['name' => 'Beta Boutique']);
        Invoice::factory()->count(10)->for($alpha)->create([
            'customer_name' => 'Old Buyer',
            'created_at' => now()->subDay(),
        ]);
        $latest = Invoice::factory()->for($beta)->create([
            'customer_name' => 'Newest Buyer',
            'total_amount' => 123000,
        ]);

        $response = $this->actingAs($admin)->get(route('admin.dashboard'));

        $response->assertOk()
            ->assertSee('آخرین فاکتورها')
            ->assertSee('Alpha Market')
            ->assertSee('Beta Boutique')
            ->assertSee('Newest Buyer')
            ->assertSee('123,000')
            ->assertViewHas('recentInvoices', function ($invoices) use ($latest): bool {
                return $invoices->count() === 10
                    && $invoices->first()->id === $latest->id
                    && $invoices->first()->store->id === $latest->store_id;
            });
    }

    public function test_dashboard_shows_alerts_for_suspended_empty_and_near_limit_stores(): void
    {
        $admin = User::factory()->admin()->create();

        $suspended = Store::factory()->suspended()->create(['name' => 'Sleepy Shop']);
        Product::factory()->for($suspended)->create();

        $empty = Store::factory()->create(['name' => 'Empty Shop']);

        $almostFull = Store::factory()->create(['name' => 'Almost Full']);
        Product::factory()->count(40)->for($almostFull)->create();
        Invoice::factory()->count(40)->for($almostFull)->create();

        $pro = Store::factory()->pro()->create(['name' => 'Pro Shop']);
        Product::factory()->count(5)->for($pro)->create();
        Invoice::factory()->count(5)->for($pro)->create();

        $normal = Store::factory()->create(['name' => 'Normal Shop']);
        Product::factory()->for($normal)->create();
        Invoice::factory()->for($normal)->create();

        $response = $this->actingAs($admin)->get(route('admin.dashboard'));

        $response->assertOk()
            ->assertSee('گزارش خطا و هشدار')
            ->assertSee('فروشگاه‌های تعلیق‌شده')
            ->assertSee('فروشگاه‌های بدون محصول')
            ->assertSee('نزدیک به سقف پلن')
            ->assertSee('40 از 50');

        $response->assertViewHas('alerts', function (array $alerts) use ($suspended, $empty, $almostFull, $pro, $normal): bool {
            $nearLimitStores = $alerts['near_limit']->pluck('store');

            return $alerts['suspended']->count() === 1
                && $alerts['suspended']->first()->is($suspended)
                && $alerts['without_products']->count() === 1
                && $alerts['without_products']->first()->is($empty)
                && $alerts['near_limit']->count() === 2
                && $nearLimitStores->every(fn (Store $store): bool => $store->is($almostFull))
                && ! $nearLimitStores->contains(fn (Store $store): bool => $store->is($pro) || $store->is($normal));
        });
    }
}
