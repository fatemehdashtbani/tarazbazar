<?php

namespace Tests\Feature\Admin;

use App\Models\Invoice;
use App\Models\Product;
use App\Models\Store;
use App\Models\SubscriptionPayment;
use App\Models\User;
use App\Support\JalaliDate;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminDashboardCardsTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_sales_chart_uses_bars_and_solar_hijri_labels(): void
    {
        $admin = User::factory()->admin()->create();
        $store = Store::factory()->create();
        Invoice::factory()->for($store)->create(['total_amount' => 100000]);

        $response = $this->actingAs($admin)->get(route('admin.dashboard'));

        $response->assertOk()
            ->assertSee('نمودار فروش')
            ->assertSee('<rect', false)
            ->assertDontSee('<polyline', false);

        $response->assertViewHas('salesChart', function (array $chart): bool {
            return $chart['mode'] === 'daily'
                && $chart['labels'][13] === JalaliDate::format(now(), '{j} {M}')
                && $chart['tooltips'][13] === JalaliDate::format(now(), '{Y}/{m}/{d}')
                && (float) $chart['values'][13] === 100000.0;
        });

        $monthly = $this->actingAs($admin)->get(route('admin.dashboard', ['chart' => 'monthly']));

        $monthly->assertOk()
            ->assertViewHas('salesChart', function (array $chart): bool {
                return $chart['mode'] === 'monthly'
                    && $chart['labels'][11] === JalaliDate::format(now()->startOfMonth(), '{M} {Y}')
                    && (float) $chart['values'][11] === 100000.0;
            });
    }

    public function test_dashboard_shows_subscription_revenue_conversion_and_support_follow_ups(): void
    {
        $admin = User::factory()->admin()->create();
        $pro = Store::factory()->pro()->create([
            'name' => 'Pro Market',
            'pro_expires_at' => now()->addDays(5),
        ]);
        Store::factory()->create(['name' => 'Free One']);
        $nearLimit = Store::factory()->create(['name' => 'Near Limit Shop']);
        Product::factory()->count(40)->for($nearLimit)->create();

        SubscriptionPayment::query()->create([
            'store_id' => $pro->id,
            'amount' => 500000,
            'paid_at' => now(),
            'recorded_by' => $admin->id,
        ]);

        $response = $this->actingAs($admin)->get(route('admin.dashboard'));

        $response->assertOk()
            ->assertSee('درآمد اشتراک پلتفرم')
            ->assertSee('500,000')
            ->assertSee('فروشگاه‌های ویژه / نرخ تبدیل')
            ->assertDontSee('۱ از ۳ فروشگاه ویژه')
            ->assertSee('۳۳٪')
            ->assertSee('پیگیری تیم پشتیبانی')
            ->assertSee('Pro Market')
            ->assertSee('Near Limit Shop');

        $response->assertViewHas('stats', function (array $stats): bool {
            return (float) $stats['subscription_revenue'] === 500000.0
                && $stats['conversion'] === 33
                && $stats['pro'] === 1
                && $stats['stores'] === 3;
        });

        $response->assertViewHas('followUps', function (array $followUps) use ($pro): bool {
            return $followUps['expiring']->count() === 1
                && $followUps['expiring']->first()->is($pro);
        });
    }

    public function test_disabled_delete_button_shows_invoice_reason(): void
    {
        $admin = User::factory()->admin()->create();
        $store = Store::factory()->create(['name' => 'دیجی‌استور']);
        Invoice::factory()->for($store)->create();

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('به دلیل وجود فاکتور مالی، امکان حذف وجود ندارد');
    }
}
