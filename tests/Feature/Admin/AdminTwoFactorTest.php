<?php

namespace Tests\Feature\Admin;

use App\Models\AuditLog;
use App\Models\User;
use App\Services\TwoFactorService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminTwoFactorTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_enable_confirm_and_disable_two_factor(): void
    {
        $admin = User::factory()->admin()->create();
        $twoFactor = app(TwoFactorService::class);

        $this->actingAs($admin)
            ->get(route('admin.two-factor.show'))
            ->assertOk()
            ->assertSee('فعال‌سازی ورود دومرحله‌ای');

        $this->actingAs($admin)
            ->post(route('admin.two-factor.enable'))
            ->assertRedirect(route('admin.two-factor.show'));

        $admin->refresh();
        $this->assertTrue($admin->hasPendingTwoFactorSetup());
        $secret = (string) $admin->two_factor_secret;
        $this->assertNotSame('', $secret);

        $this->actingAs($admin)
            ->get(route('admin.two-factor.show'))
            ->assertOk()
            ->assertSee($secret);

        $this->actingAs($admin)
            ->post(route('admin.two-factor.confirm'), ['code' => '000000'])
            ->assertSessionHasErrors('code');

        $this->assertFalse($admin->fresh()->hasTwoFactorEnabled());

        $this->actingAs($admin)
            ->post(route('admin.two-factor.confirm'), ['code' => $twoFactor->currentCode($secret)])
            ->assertRedirect(route('admin.two-factor.show'))
            ->assertSessionHasNoErrors()
            ->assertSessionHas('two_factor_recovery_codes');

        $admin->refresh();
        $this->assertTrue($admin->hasTwoFactorEnabled());
        $this->assertCount(8, (array) $admin->two_factor_recovery_codes);
        $this->assertDatabaseHas('audit_logs', ['action' => 'admin.two_factor.enabled', 'subject_id' => $admin->id]);

        $this->actingAs($admin)
            ->get(route('admin.profile.show'))
            ->assertOk()
            ->assertSee('ورود دومرحله‌ای (2FA)')
            ->assertSee('مدیریت ورود دومرحله‌ای');

        $this->actingAs($admin)
            ->post(route('admin.two-factor.disable'), ['password' => 'wrong-password'])
            ->assertSessionHasErrors('password');

        $this->assertTrue($admin->fresh()->hasTwoFactorEnabled());

        $this->actingAs($admin)
            ->post(route('admin.two-factor.disable'), ['password' => 'password'])
            ->assertRedirect(route('admin.two-factor.show'));

        $admin->refresh();
        $this->assertFalse($admin->hasTwoFactorEnabled());
        $this->assertNull($admin->two_factor_secret);
        $this->assertDatabaseHas('audit_logs', ['action' => 'admin.two_factor.disabled', 'subject_id' => $admin->id]);
    }

    public function test_login_with_two_factor_requires_valid_code_or_recovery_code(): void
    {
        $twoFactor = app(TwoFactorService::class);
        $admin = User::factory()->admin()->create();
        $secret = $twoFactor->generateSecret();
        $recoveryCodes = $twoFactor->generateRecoveryCodes();

        $admin->forceFill([
            'two_factor_secret' => $secret,
            'two_factor_recovery_codes' => $twoFactor->hashRecoveryCodes($recoveryCodes),
            'two_factor_confirmed_at' => now(),
        ])->save();

        $this->post('/login', ['email' => $admin->email, 'password' => 'password'])
            ->assertRedirect(route('two-factor.challenge'));
        $this->assertGuest();

        $this->get(route('two-factor.challenge'))
            ->assertOk()
            ->assertSee('ورود دومرحله‌ای');

        $this->post(route('two-factor.challenge.verify'), ['code' => '000000'])
            ->assertSessionHasErrors('code');
        $this->assertGuest();
        $this->assertDatabaseHas('audit_logs', ['action' => 'auth.two_factor_failed', 'actor_id' => $admin->id]);

        $this->post(route('two-factor.challenge.verify'), ['code' => $twoFactor->currentCode($secret)])
            ->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($admin->fresh());
        $this->assertDatabaseHas('audit_logs', ['action' => 'auth.two_factor_passed', 'actor_id' => $admin->id]);

        $this->post('/logout');

        $this->post('/login', ['email' => $admin->email, 'password' => 'password'])
            ->assertRedirect(route('two-factor.challenge'));

        $this->post(route('two-factor.challenge.verify'), ['code' => $recoveryCodes[0]])
            ->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticated();
        $this->assertCount(7, (array) $admin->fresh()->two_factor_recovery_codes);

        $this->post('/logout');

        $this->post('/login', ['email' => $admin->email, 'password' => 'password'])
            ->assertRedirect(route('two-factor.challenge'));

        $this->post(route('two-factor.challenge.verify'), ['code' => $recoveryCodes[0]])
            ->assertSessionHasErrors('code');
        $this->assertGuest();
    }

    public function test_two_factor_challenge_is_rate_limited(): void
    {
        $twoFactor = app(TwoFactorService::class);
        $admin = User::factory()->admin()->create();
        $admin->forceFill([
            'two_factor_secret' => $twoFactor->generateSecret(),
            'two_factor_confirmed_at' => now(),
        ])->save();

        $this->post('/login', ['email' => $admin->email, 'password' => 'password'])
            ->assertRedirect(route('two-factor.challenge'));

        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->post(route('two-factor.challenge.verify'), ['code' => '000000'])
                ->assertSessionHasErrors('code');
        }

        $this->post(route('two-factor.challenge.verify'), ['code' => '000000'])
            ->assertSessionHasErrors('code');

        $message = (string) session('errors')->first('code');
        $this->assertStringContainsString('بیش از حد مجاز', $message);
        $this->assertGuest();
    }

    public function test_admin_login_is_rate_limited_after_five_failed_attempts(): void
    {
        $admin = User::factory()->admin()->create();

        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->post('/login', ['email' => $admin->email, 'password' => 'wrong-password'])
                ->assertSessionHasErrors('email');
        }

        $this->post('/login', ['email' => $admin->email, 'password' => 'password'])
            ->assertSessionHasErrors('email');

        $this->assertGuest();
        $this->assertStringContainsString('تلاش‌های ورود بیش از حد مجاز', (string) session('errors')->first('email'));

        $log = AuditLog::query()->where('action', 'auth.login_blocked')->latest('id')->firstOrFail();
        $this->assertSame('rate_limited', $log->meta['reason'] ?? null);
        $this->assertSame($admin->id, $log->subject_id);
    }
}
