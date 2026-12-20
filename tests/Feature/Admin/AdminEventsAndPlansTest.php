<?php

namespace Tests\Feature\Admin;

use App\Enums\PlanResource;
use App\Enums\StorePlan;
use App\Models\AuditLog;
use App\Models\Coupon;
use App\Models\Store;
use App\Models\SubscriptionPayment;
use App\Models\User;
use App\Services\PlanLimitService;
use App\Support\PlanSettings;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminEventsAndPlansTest extends TestCase
{
    use RefreshDatabase;

    public function test_failed_login_and_unauthorized_access_are_logged_in_the_event_report(): void
    {
        $this->post('/login', [
            'email' => 'ghost@example.com',
            'password' => 'wrong-password',
        ])->assertSessionHasErrors('email');

        $this->assertDatabaseHas('audit_logs', ['action' => 'auth.login_failed', 'actor_id' => null]);

        $store = Store::factory()->create(['name' => 'Alpha Market']);
        $seller = User::factory()->seller($store)->create();

        $this->actingAs($seller)->get(route('admin.dashboard'))->assertForbidden();
        $this->assertDatabaseHas('audit_logs', ['action' => 'access.denied', 'actor_id' => $seller->id]);

        $admin = User::factory()->admin()->create(['name' => 'Admin Reporter']);

        $this->actingAs($admin)
            ->get(route('admin.audit-logs.index'))
            ->assertOk()
            ->assertSee('گزارش رویدادها')
            ->assertSee('تلاش ناموفق ورود')
            ->assertSee('ghost@example.com')
            ->assertSee('دسترسی غیرمجاز');

        $this->actingAs($admin)
            ->get(route('admin.audit-logs.index', ['type' => 'access']))
            ->assertOk()
            ->assertSee('دسترسی غیرمجاز')
            ->assertSee('Alpha Market');
    }

    public function test_event_report_shows_who_suspended_or_changed_the_plan_and_the_reason(): void
    {
        $admin = User::factory()->admin()->create(['name' => 'Ali Admin']);
        $store = Store::factory()->create(['name' => 'Alpha Market']);

        $this->actingAs($admin)
            ->patch(route('admin.stores.status.update', $store), [
                'status' => 'suspended',
                'reason' => 'فعالیت مشکوک',
            ])
            ->assertRedirect(route('admin.dashboard'));

        $statusLog = AuditLog::query()->where('action', 'store.status.updated')->latest('id')->firstOrFail();
        $this->assertSame('فعالیت مشکوک', $statusLog->meta['reason']);
        $this->assertSame($admin->id, $statusLog->actor_id);

        $this->actingAs($admin)
            ->patch(route('admin.stores.plan.update', $store), ['plan' => 'pro'])
            ->assertRedirect(route('admin.dashboard'));

        $this->actingAs($admin)
            ->get(route('admin.audit-logs.index', ['type' => 'store']))
            ->assertOk()
            ->assertSee('Ali Admin')
            ->assertSee('ali')
            ->assertSee('تغییر وضعیت فروشگاه')
            ->assertSee('دلیل: فعالیت مشکوک')
            ->assertSee('تغییر پلن فروشگاه')
            ->assertSee('از رایگان به ویژه')
            ->assertSee('Alpha Market');
    }

    public function test_suspending_a_store_requires_a_reason_and_delete_records_it(): void
    {
        $admin = User::factory()->admin()->create();
        $store = Store::factory()->create();

        $this->actingAs($admin)
            ->patch(route('admin.stores.status.update', $store), ['status' => 'suspended'])
            ->assertSessionHasErrors('reason');

        $this->assertDatabaseMissing('audit_logs', ['action' => 'store.status.updated']);

        $this->actingAs($admin)
            ->delete(route('admin.stores.destroy', $store), ['reason' => 'حذف به درخواست مالک'])
            ->assertRedirect(route('admin.dashboard'))
            ->assertSessionHasNoErrors();

        $deleteLog = AuditLog::query()->where('action', 'store.deleted')->firstOrFail();
        $this->assertSame('حذف به درخواست مالک', $deleteLog->meta['reason']);
    }

    public function test_admin_can_edit_plan_limits_and_price(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get(route('admin.plans.index'))
            ->assertOk()
            ->assertSee('مدیریت پلن‌ها و کدهای تخفیف')
            ->assertSee('محدودیت‌های پلن‌ها');

        $this->actingAs($admin)
            ->put(route('admin.plans.update'), [
                'price_toman' => 9000000,
                'limits' => [
                    'free' => [
                        'products' => 5,
                        'invoices' => 50,
                        'categories' => 10,
                        'customers' => 100,
                        'members' => 0,
                    ],
                    'pro' => [
                        'products' => null,
                        'invoices' => null,
                        'categories' => null,
                        'customers' => null,
                        'members' => null,
                    ],
                ],
            ])
            ->assertRedirect(route('admin.plans.index'))
            ->assertSessionHasNoErrors();

        $freeStore = Store::factory()->create(['plan' => StorePlan::Free]);

        $this->assertSame(5, app(PlanLimitService::class)->limit($freeStore, PlanResource::Products));
        $this->assertSame(50, app(PlanLimitService::class)->limit($freeStore, PlanResource::Invoices));

        $proStore = Store::factory()->pro()->create();
        $this->assertNull(app(PlanLimitService::class)->limit($proStore, PlanResource::Products));
        $this->assertSame(9000000, app(PlanSettings::class)->proAnnualPriceToman());
        $this->assertDatabaseHas('audit_logs', ['action' => 'plan.limits.updated']);
        $this->get('/plans')->assertOk()->assertSee('9,000,000');
    }

    public function test_admin_can_activate_trial_record_payment_and_manage_coupons(): void
    {
        $admin = User::factory()->admin()->create();
        $store = Store::factory()->create(['plan' => StorePlan::Free]);

        $this->actingAs($admin)
            ->post(route('admin.plans.trial'), ['store_id' => $store->id])
            ->assertRedirect(route('admin.plans.index'));

        $store->refresh();
        $this->assertSame(StorePlan::Pro, $store->plan);
        $this->assertNotNull($store->pro_expires_at);
        $this->assertTrue($store->pro_expires_at->between(now()->addDays(13), now()->addDays(15)));
        $this->assertDatabaseHas('audit_logs', ['action' => 'store.trial.activated', 'store_id' => $store->id]);

        $this->actingAs($admin)
            ->post(route('admin.plans.payments.store'), [
                'store_id' => $store->id,
                'amount' => 1200000,
                'paid_at' => '2026-12-17',
                'note' => 'واریز کارت به کارت',
            ])
            ->assertRedirect(route('admin.plans.index'));

        $this->assertDatabaseHas('subscription_payments', [
            'store_id' => $store->id,
            'amount' => 1200000,
            'recorded_by' => $admin->id,
        ]);
        $store->refresh();
        $this->assertSame('2027-12-17', $store->pro_expires_at?->format('Y-m-d'));
        $this->assertDatabaseHas('audit_logs', ['action' => 'subscription.payment.recorded', 'store_id' => $store->id]);
        $this->assertSame(1200000.0, (float) SubscriptionPayment::query()->sum('amount'));

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('1,200,000');

        $this->actingAs($admin)
            ->post(route('admin.plans.coupons.store'), [
                'code' => 'welcome20',
                'percent' => 20,
                'max_uses' => 10,
                'expires_at' => '2026-12-31',
            ])
            ->assertRedirect(route('admin.plans.index'))
            ->assertSessionHasNoErrors();

        $coupon = Coupon::query()->where('code', 'WELCOME20')->firstOrFail();
        $this->assertSame(20, $coupon->percent);
        $this->assertTrue($coupon->is_active);
        $this->assertDatabaseHas('audit_logs', ['action' => 'coupon.created', 'subject_id' => $coupon->id]);

        $this->actingAs($admin)
            ->patch(route('admin.plans.coupons.toggle', $coupon))
            ->assertRedirect(route('admin.plans.index'));

        $this->assertFalse($coupon->fresh()->is_active);
        $this->assertDatabaseHas('audit_logs', ['action' => 'coupon.toggled', 'subject_id' => $coupon->id]);
    }
}
