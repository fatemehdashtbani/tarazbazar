<?php

namespace App\Http\Requests\Auth;

use App\Enums\StoreStatus;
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
     * @throws ValidationException
     */
    public function authenticate(): void
    {
        $this->ensureIsNotRateLimited();

        $email = $this->string('email')->value();
        $user = User::query()->where('email', $email)->first();

        if (! $user instanceof User || ! Hash::check($this->string('password'), $user->password)) {
            RateLimiter::hit($this->throttleKey());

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

        Auth::login($user, $this->boolean('remember'));

        RateLimiter::clear($this->throttleKey());
    }

    /**
     * Ensure the login request is not rate limited.
     *
     * @throws ValidationException
     */
    protected function ensureIsNotRateLimited(): void
    {
        if (! RateLimiter::tooManyAttempts($this->throttleKey(), 5)) {
            return;
        }

        event(new Lockout($this));

        $seconds = RateLimiter::availableIn($this->throttleKey());

        throw ValidationException::withMessages([
            'email' => 'تلاش‌های ورود بیش از حد مجاز بود. لطفا '.ceil($seconds / 60).' دقیقه دیگر دوباره امتحان کنید.',
        ]);
    }

    /**
     * Get the rate limiting throttle key for the request.
     */
    protected function throttleKey(): string
    {
        return Str::transliterate(Str::lower($this->string('email')).'|'.$this->ip());
    }
}
