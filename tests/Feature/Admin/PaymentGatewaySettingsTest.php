<?php

namespace Tests\Feature\Admin;

use App\Enums\StorePlan;
use App\Models\Store;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class PaymentGatewaySettingsTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_saves_gateway_settings_and_seller_redirects_to_gateway(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get(route('admin.plans.index'))
            ->assertOk()
            ->assertSee('تنظیمات درگاه پرداخت آنلاین (زرین‌پال)')
            ->assertSee('تنظیم نشده');

        $this->actingAs($admin)
            ->put(route('admin.plans.payment-gateway.update'), [
                'merchant_id' => '11111111-2222-3333-4444-555555555555',
                'sandbox' => '1',
            ])
            ->assertRedirect(route('admin.plans.index'))
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('settings', [
            'key' => 'zarinpal_merchant_id',
            'value' => '11111111-2222-3333-4444-555555555555',
        ]);
        $this->assertDatabaseHas('settings', [
            'key' => 'zarinpal_sandbox',
            'value' => '1',
        ]);
        $this->assertDatabaseHas('audit_logs', ['action' => 'plan.payment_gateway.updated']);

        $this->actingAs($admin)
            ->get(route('admin.plans.index'))
            ->assertOk()
            ->assertSee('تنظیم شده');

        Http::fake([
            'sandbox.zarinpal.com/pg/v4/payment/request.json' => Http::response([
                'data' => [
                    'code' => 100,
                    'authority' => 'A00000000000000000000000000000000009',
                ],
            ]),
        ]);

        $store = Store::factory()->create(['plan' => StorePlan::Free]);
        $seller = User::factory()->seller($store)->create();

        $this->actingAs($seller)
            ->post(route('seller.upgrade.checkout'))
            ->assertRedirect('https://sandbox.zarinpal.com/pg/StartPay/A00000000000000000000000000000000009');

        Http::assertSent(fn ($request): bool => str_contains($request->url(), 'sandbox.zarinpal.com/pg/v4/payment/request.json')
            && $request['merchant_id'] === '11111111-2222-3333-4444-555555555555');
    }

    public function test_limited_admin_without_plans_permission_cannot_change_gateway(): void
    {
        $limited = User::factory()->admin()->create([
            'is_super_admin' => false,
            'admin_permissions' => ['support'],
        ]);

        $this->actingAs($limited)
            ->put(route('admin.plans.payment-gateway.update'), ['merchant_id' => 'test'])
            ->assertForbidden();

        $this->assertDatabaseMissing('settings', ['key' => 'zarinpal_merchant_id']);
    }

    public function test_blank_merchant_id_clears_configuration_and_shows_clear_error(): void
    {
        config(['services.zarinpal.merchant_id' => null]);

        $admin = User::factory()->admin()->create();
        $store = Store::factory()->create(['plan' => StorePlan::Free]);
        $seller = User::factory()->seller($store)->create();

        $this->actingAs($admin)
            ->put(route('admin.plans.payment-gateway.update'), ['merchant_id' => ''])
            ->assertRedirect(route('admin.plans.index'))
            ->assertSessionHasNoErrors();

        $this->actingAs($seller)
            ->post(route('seller.upgrade.checkout'))
            ->assertSessionHasErrors('payment');

        $message = (string) session('errors')->first('payment');
        $this->assertStringContainsString('تنظیمات درگاه پرداخت', $message);
    }
}
