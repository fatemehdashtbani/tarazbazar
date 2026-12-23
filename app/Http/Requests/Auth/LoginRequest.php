<?php

namespace App\Http\Requests\Auth;

use App\Enums\StoreStatus;
use App\Enums\UserRole;
use App\Models\User;
use App\Services\AuditLogger;
use Illuminate\Auth\Events\Lockout;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class LoginRequest extends FormRequest
{
    /**
     * Maximum failed login attempts before the account is locked.
     */
    private const MAX_ATTEMPTS = 5;

    /**
     * Lockout time for admin panel login attempts in seconds.
     */
    private const ADMIN_LOCKOUT_SECONDS = 900;

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ];
    }

    /**
     * Get the Persian error messages for the login rules.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'email.required' => 'ایمیل را وارد کنید.',
            'email.email' => 'ایمیل وارد شده معتبر نیست.',
            'password.required' => 'رمز عبور را وارد کنید.',
        ];
    }

    /**
     * Attempt to authenticate the request's credentials.
     *
     * @return bool True when the admin must pass a two-factor challenge first.
     *
     * @throws ValidationException
     */
    public function authenticate(): bool
    {
        $email = $this->string('email')->value();
        $user = User::query()->where('email', $email)->first();
        $isAdmin = $user?->role === UserRole::Admin;

        $this->ensureIsNotRateLimited($isAdmin, $user, $email);

        if (! $user instanceof User || ! Hash::check($this->string('password'), $user->password)) {
            RateLimiter::hit($this->throttleKey($isAdmin), $isAdmin ? self::ADMIN_LOCKOUT_SECONDS : 60);

            app(AuditLogger::class)->record($user?->store, null, 'auth.login_failed', $user, [
                'email' => $email,
                'ip' => $this->ip(),
            ]);

            throw ValidationException::withMessages([
                'email' => 'ایمیل یا رمز عبور درست نیست.',
            ]);
        }

        if ($user->isSuspended()) {
            app(AuditLogger::class)->record($user->store, null, 'auth.login_blocked', $user, [
                'email' => $email,
                'reason' => 'suspended',
                'ip' => $this->ip(),
            ]);

            abort(403, 'حساب کاربری شما تعلیق شده است.');
        }

        if ($user->store?->status === StoreStatus::Suspended) {
            app(AuditLogger::class)->record($user->store, null, 'auth.login_blocked', $user, [
                'email' => $email,
                'reason' => 'store_suspended',
                'ip' => $this->ip(),
            ]);

            abort(403, 'فروشگاه شما تعلیق شده است.');
        }

        RateLimiter::clear($this->throttleKey($isAdmin));

        if ($isAdmin && $user->hasTwoFactorEnabled()) {
            $this->session()->put([
                'auth.two_factor.user_id' => $user->getKey(),
                'auth.two_factor.remember' => $this->boolean('remember'),
            ]);

            return true;
        }

        Auth::login($user, $this->boolean('remember'));

        return false;
    }

    /**
     * Ensure the login request is not rate limited.
     *
     * @throws ValidationException
     */
    protected function ensureIsNotRateLimited(bool $isAdmin, ?User $user, string $email): void
    {
        if (! RateLimiter::tooManyAttempts($this->throttleKey($isAdmin), self::MAX_ATTEMPTS)) {
            return;
        }

        event(new Lockout($this));

        $seconds = RateLimiter::availableIn($this->throttleKey($isAdmin));

        if ($isAdmin) {
            app(AuditLogger::class)->record($user?->store, null, 'auth.login_blocked', $user, [
                'email' => $email,
                'reason' => 'rate_limited',
                'ip' => $this->ip(),
            ]);
        }

        throw ValidationException::withMessages([
            'email' => 'تلاش‌های ورود بیش از حد مجاز بود. لطفا '.ceil($seconds / 60).' دقیقه دیگر دوباره امتحان کنید.',
        ]);
    }

    /**
     * Get the rate limiting throttle key for the request.
     */
    protected function throttleKey(bool $isAdmin = false): string
    {
        $key = Str::transliterate(Str::lower($this->string('email')).'|'.$this->ip());

        return $isAdmin ? 'admin-login|'.$key : $key;
    }
}
