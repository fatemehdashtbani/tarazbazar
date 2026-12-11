<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use App\Notifications\ResetPasswordNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Tests\TestCase;

class PasswordResetTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_open_the_forgot_password_page(): void
    {
        $this->get(route('password.request'))
            ->assertOk()
            ->assertSee('بازیابی رمز عبور');
    }

    public function test_seller_receives_a_reset_link_notification(): void
    {
        Notification::fake();

        $seller = User::factory()->seller()->create();

        $this->post(route('password.email'), ['email' => $seller->email])
            ->assertSessionHasNoErrors()
            ->assertSessionHas('status', 'لینک بازیابی رمز عبور به ایمیل شما ارسال شد.');

        Notification::assertSentTo($seller, ResetPasswordNotification::class);
    }

    public function test_reset_link_is_not_sent_for_an_unknown_email(): void
    {
        Notification::fake();

        $this->post(route('password.email'), ['email' => 'nobody@example.com'])
            ->assertSessionHasErrors('email');

        Notification::assertNothingSent();
    }

    public function test_seller_can_reset_the_password_with_a_valid_token(): void
    {
        $seller = User::factory()->seller()->create();
        $token = Password::createToken($seller);

        $this->get(route('password.reset', ['token' => $token, 'email' => $seller->email]))
            ->assertOk()
            ->assertSee('تعیین رمز عبور جدید')
            ->assertSee($seller->email);

        $this->post(route('password.store'), [
            'token' => $token,
            'email' => $seller->email,
            'password' => 'new-secret-password',
            'password_confirmation' => 'new-secret-password',
        ])
            ->assertRedirect(route('login'))
            ->assertSessionHas('status', 'رمز عبور شما تغییر کرد. اکنون می‌توانید وارد شوید.');

        $this->assertTrue(Hash::check('new-secret-password', $seller->fresh()->password));

        $this->post('/login', [
            'email' => $seller->email,
            'password' => 'new-secret-password',
        ])->assertRedirect(route('seller.dashboard'));

        $this->assertAuthenticatedAs($seller->fresh());
    }

    public function test_password_reset_fails_with_an_invalid_token(): void
    {
        $seller = User::factory()->seller()->create();

        $this->post(route('password.store'), [
            'token' => 'invalid-token',
            'email' => $seller->email,
            'password' => 'new-secret-password',
            'password_confirmation' => 'new-secret-password',
        ])->assertSessionHasErrors('email');

        $this->assertTrue(Hash::check('password', $seller->fresh()->password));
    }

    public function test_new_password_must_be_confirmed(): void
    {
        $seller = User::factory()->seller()->create();
        $token = Password::createToken($seller);

        $this->post(route('password.store'), [
            'token' => $token,
            'email' => $seller->email,
            'password' => 'new-secret-password',
            'password_confirmation' => 'different-password',
        ])->assertSessionHasErrors('password');
    }

    public function test_authenticated_user_is_redirected_away_from_the_forgot_password_page(): void
    {
        $seller = User::factory()->seller()->create();

        $this->actingAs($seller)
            ->get(route('password.request'))
            ->assertRedirect('/');
    }
}
