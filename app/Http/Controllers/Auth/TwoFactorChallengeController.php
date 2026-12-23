<?php

namespace App\Http\Controllers\Auth;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\AuditLogger;
use App\Services\TwoFactorService;
use App\Support\PersianDigits;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\View\View;

class TwoFactorChallengeController extends Controller
{
    /**
     * Rate limit for two-factor challenge attempts.
     */
    private const MAX_ATTEMPTS = 5;

    /**
     * Show the two-factor code form for an admin who passed the password step.
     */
    public function create(Request $request): View|RedirectResponse
    {
        if ($request->session()->get('auth.two_factor.user_id') === null) {
            return redirect()->route('login');
        }

        return view('auth.two-factor-challenge');
    }

    /**
     * Verify the authenticator code or recovery code and finish the login.
     */
    public function store(Request $request, TwoFactorService $twoFactor, AuditLogger $audit): RedirectResponse
    {
        $userId = $request->session()->get('auth.two_factor.user_id');
        $user = $userId !== null ? User::query()->find($userId) : null;

        if (! $user instanceof User || $user->role !== UserRole::Admin || ! $user->hasTwoFactorEnabled()) {
            $request->session()->forget(['auth.two_factor.user_id', 'auth.two_factor.remember']);

            return redirect()->route('login');
        }

        $throttleKey = 'two-factor-challenge:'.$user->getKey().'|'.$request->ip();

        if (RateLimiter::tooManyAttempts($throttleKey, self::MAX_ATTEMPTS)) {
            $seconds = RateLimiter::availableIn($throttleKey);

            return back()->withErrors([
                'code' => 'تلاش‌های ناموفق بیش از حد مجاز بود. لطفا '.ceil($seconds / 60).' دقیقه دیگر دوباره امتحان کنید.',
            ]);
        }

        $validated = $request->validate([
            'code' => ['required', 'string', 'max:50'],
        ], [
            'code.required' => 'کد ورود دومرحله‌ای یا کد بازیابی را وارد کنید.',
            'code.max' => 'کد واردشده معتبر نیست.',
        ]);

        $code = trim((string) $validated['code']);
        $isTotpCode = preg_match('/^\d{6}$/', preg_replace('/\D/', '', PersianDigits::toLatin($code)) ?? '') === 1;
        $valid = $isTotpCode
            ? $twoFactor->verifyCode((string) $user->two_factor_secret, $code)
            : $twoFactor->verifyRecoveryCode($user, $code);

        if (! $valid) {
            RateLimiter::hit($throttleKey, 60);
            $audit->record(null, $user, 'auth.two_factor_failed', $user, ['ip' => $request->ip()]);

            return back()
                ->withErrors(['code' => 'کد واردشده نادرست یا منقضی شده است.'])
                ->withInput();
        }

        RateLimiter::clear($throttleKey);
        $remember = (bool) $request->session()->pull('auth.two_factor.remember', false);
        $request->session()->forget(['auth.two_factor.user_id', 'auth.two_factor.remember']);

        Auth::login($user, $remember);
        $request->session()->regenerate();
        $user->forceFill(['last_login_at' => now()])->save();

        $audit->record(null, $user, 'auth.two_factor_passed', $user, ['ip' => $request->ip()]);

        return redirect()->intended(match ($user->role) {
            UserRole::Admin => route('admin.dashboard'),
            default => '/',
        });
    }
}
