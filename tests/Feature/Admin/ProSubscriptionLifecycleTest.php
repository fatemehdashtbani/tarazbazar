<?php

namespace Tests\Feature\Admin;

use App\Enums\StorePlan;
use App\Jobs\DowngradeExpiredProStores;
use App\Jobs\WarnExpiringProSubscriptions;
use App\Models\Coupon;
use App\Models\Store;
use App\Models\SubscriptionPayment;
use App\Models\User;
use App\Notifications\ProExpiryWarningNotification;
use App\Services\AuditLogger;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class ProSubscriptionLifecycleTest extends TestCase
{
    use RefreshDatabase;

    public function test_warning_job_notifies_owner_one_week_before_expiry_once(): void
    {
        Notification::fake();
        $expiring = Store::factory()->pro()->create([
            'name' => 'Expiring Shop',
            'pro_expires_at' => now()->addDays(3),
        ]);
        $owner = User::factory()->seller($expiring)->create(['email' => 'owner@example.com']);

        $far = Store::factory()->pro()->create(['pro_expires_at' => now()->addDays(20)]);

        app(WarnExpiringProSubscriptions::class)->handle(app(AuditLogger::class));

        Notification::assertSentOnDemand(ProExpiryWarningNotification::class, function (ProExpiryWarningNotification $notification, array $channels, object $notifiable): bool {
            return $notifiable->routes['mail'] === 'owner@example.com'
                && $notification->store->is(Store::query()->where('name', 'Expiring Shop')->first());
        });
        Notification::assertSentOnDemandTimes(ProExpiryWarningNotification::class, 1);

        $this->assertNotNull($expiring->fresh()->pro_expiry_warned_at);
        $this->assertDatabaseHas('audit_logs', ['action' => 'store.pro.expiry_warning_sent', 'store_id' => $expiring->id]);
        $this->assertNull($far->fresh()->pro_expiry_warned_at);

        app(WarnExpiringProSubscriptions::class)->handle(app(AuditLogger::class));
        Notification::assertSentOnDemandTimes(ProExpiryWarningNotification::class, 1);
        $this->assertNotNull($owner->fresh());
    }

    public function test_downgrade_job_returns_expired_pro_stores_to_free(): void
    {
        $expired = Store::factory()->pro()->create([
            'name' => 'Expired Shop',
            'pro_expires_at' => now()->subDay(),
        ]);
        $active = Store::factory()->pro()->create([
            'name' => 'Active Shop',
            'pro_expires_at' => now()->addDays(10),
        ]);

        app(DowngradeExpiredProStores::class)->handle(app(AuditLogger::class));

        $expired->refresh();
        $this->assertSame(StorePlan::Free, $expired->plan);
        $this->assertNull($expired->pro_expires_at);
        $this->assertSame(StorePlan::Pro, $active->fresh()->plan);
        $this->assertDatabaseHas('audit_logs', ['action' => 'store.plan.expired', 'store_id' => $expired->id]);
    }

    public function test_seller_can_start_online_payment_and_callback_activates_pro(): void
    {
        config([
            'services.zarinpal.merchant_id' => 'test-merchant',
            'services.zarinpal.sandbox' => true,
            'plans.pro.annual_price_rial' => 79_000_000,
        ]);

        Http::fake([
            'sandbox.zarinpal.com/pg/v4/payment/request.json' => Http::response([
                'data' => ['code' => 100, 'message' => 'Success', 'authority' => 'A00000000000000000000000000000000001'],
                'errors' => [],
            ]),
            'sandbox.zarinpal.com/pg/v4/payment/verify.json' => Http::response([
                'data' => ['code' => 100, 'ref_id' => 987654321, 'message' => 'Verified'],
                'errors' => [],
            ]),
        ]);

        $store = Store::factory()->create(['plan' => StorePlan::Free]);
        $seller = User::factory()->seller($store)->create();
        $coupon = Coupon::query()->create([
            'code' => 'OFF20',
            'percent' => 20,
            'max_uses' => 5,
            'is_active' => true,
        ]);

        $this->actingAs($seller)
            ->get(route('seller.upgrade.index'))
            ->assertOk()
            ->assertSee('پرداخت آنلاین و فعال‌سازی Pro')
            ->assertSee('7,900,000');

        $response = $this->actingAs($seller)
            ->post(route('seller.upgrade.checkout'), ['coupon_code' => 'off20']);

        $response->assertRedirect('https://sandbox.zarinpal.com/pg/StartPay/A00000000000000000000000000000000001');

        $payment = SubscriptionPayment::query()->firstOrFail();
        $this->assertSame('pending', $payment->status);
        $this->assertSame('A00000000000000000000000000000000001', $payment->authority);
        $this->assertSame(6320000, (int) $payment->amount);
        $this->assertSame(1580000, (int) $payment->discount_amount);
        $this->assertSame(0, $coupon->fresh()->used_count);

        Http::assertSent(fn ($request): bool => str_contains($request->url(), 'request.json')
            && $request['amount'] === 63200000
            && $request['merchant_id'] === 'test-merchant');

        $callback = $this->actingAs($seller)->get(route('seller.upgrade.callback', [
            'Authority' => 'A00000000000000000000000000000000001',
            'Status' => 'OK',
        ]));

        $callback->assertRedirect(route('seller.upgrade.index'))->assertSessionHasNoErrors();

        $payment->refresh();
        $store->refresh();
        $this->assertSame('paid', $payment->status);
        $this->assertSame('987654321', $payment->reference_id);
        $this->assertNotNull($payment->paid_at);
        $this->assertSame(StorePlan::Pro, $store->plan);
        $this->assertTrue($store->pro_expires_at->between(now()->addYear()->subDay(), now()->addYear()->addDay()));
        $this->assertSame(1, $coupon->fresh()->used_count);
        $this->assertDatabaseHas('audit_logs', ['action' => 'subscription.payment.paid', 'store_id' => $store->id]);

        $this->actingAs($seller)
            ->get(route('seller.upgrade.index'))
            ->assertOk()
            ->assertSee('پرداخت موفق');

        $this->actingAs($seller)
            ->get(route('admin.dashboard'))
            ->assertForbidden();
    }

    public function test_cancelled_or_failed_payment_does_not_activate_pro(): void
    {
        config(['services.zarinpal.merchant_id' => 'test-merchant', 'services.zarinpal.sandbox' => true]);

        Http::fake([
            'sandbox.zarinpal.com/pg/v4/payment/request.json' => Http::response([
                'data' => ['code' => 100, 'authority' => 'A00000000000000000000000000000000002'],
            ]),
        ]);

        $store = Store::factory()->create(['plan' => StorePlan::Free]);
        $seller = User::factory()->seller($store)->create();

        $this->actingAs($seller)->post(route('seller.upgrade.checkout'));
        $payment = SubscriptionPayment::query()->firstOrFail();

        $this->actingAs($seller)
            ->get(route('seller.upgrade.callback', [
                'Authority' => $payment->authority,
                'Status' => 'NOK',
            ]))
            ->assertRedirect(route('seller.upgrade.index'))
            ->assertSessionHasErrors('payment');

        $this->assertSame('failed', $payment->fresh()->status);
        $this->assertSame(StorePlan::Free, $store->fresh()->plan);
        $this->assertDatabaseHas('audit_logs', ['action' => 'subscription.payment.failed', 'store_id' => $store->id]);
    }

    public function test_online_payment_validates_coupon_and_requires_configured_gateway(): void
    {
        config(['services.zarinpal.merchant_id' => 'test-merchant', 'services.zarinpal.sandbox' => true]);

        Http::fake([
            'sandbox.zarinpal.com/pg/v4/payment/request.json' => Http::response([
                'data' => ['code' => 100, 'authority' => 'A00000000000000000000000000000000003'],
            ]),
        ]);

        $store = Store::factory()->create();
        $seller = User::factory()->seller($store)->create();
        Coupon::query()->create(['code' => 'DEAD', 'percent' => 10, 'is_active' => false]);

        $this->actingAs($seller)
            ->post(route('seller.upgrade.checkout'), ['coupon_code' => 'DEAD'])
            ->assertSessionHasErrors('coupon_code');

        $this->actingAs($seller)
            ->post(route('seller.upgrade.checkout'), ['coupon_code' => 'MISSING'])
            ->assertSessionHasErrors('coupon_code');

        $this->assertSame(0, SubscriptionPayment::query()->count());

        config(['services.zarinpal.merchant_id' => null]);

        $this->actingAs($seller)
            ->post(route('seller.upgrade.checkout'))
            ->assertSessionHasErrors('payment');

        $this->assertSame('failed', SubscriptionPayment::query()->firstOrFail()->status);
    }
}
