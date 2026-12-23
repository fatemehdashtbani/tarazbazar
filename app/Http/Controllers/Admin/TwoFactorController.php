<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\AuditLogger;
use App\Services\TwoFactorService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TwoFactorController extends Controller
{
    /**
     * Display the two-factor authentication setup and status of the logged-in admin.
     */
    public function show(Request $request, TwoFactorService $twoFactor): View
    {
        $admin = $request->user();
        $pendingSecret = $admin->hasPendingTwoFactorSetup() ? $admin->two_factor_secret : null;

        return view('admin.two-factor.show', [
            'enabled' => $admin->hasTwoFactorEnabled(),
            'pending' => $pendingSecret !== null,
            'secret' => $pendingSecret,
            'otpauthUrl' => $pendingSecret !== null ? $twoFactor->otpauthUrl($admin, $pendingSecret) : null,
            'recoveryCodes' => (array) session('two_factor_recovery_codes', []),
        ]);
    }

    /**
     * Generate a new secret for the logged-in admin and show setup instructions.
     */
    public function enable(Request $request, TwoFactorService $twoFactor): RedirectResponse
    {
        $admin = $request->user();

        if ($admin->hasTwoFactorEnabled()) {
            return redirect()
                ->route('admin.two-factor.show')
                ->with('status', 'ورود دومرحله‌ای از قبل فعال است.');
        }

        $admin->forceFill([
            'two_factor_secret' => $twoFactor->generateSecret(),
            'two_factor_recovery_codes' => null,
            'two_factor_confirmed_at' => null,
        ])->save();

        return redirect()
            ->route('admin.two-factor.show')
            ->with('status', 'کلید ورود دومرحله‌ای ساخته شد. کد ۶ رقمی برنامه احراز هویت را برای تایید وارد کنید.');
    }

    /**
     * Confirm the generated secret with a valid 6-digit code and issue recovery codes.
     */
    public function confirm(Request $request, TwoFactorService $twoFactor, AuditLogger $audit): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:20'],
        ], [
            'code.required' => 'کد ۶ رقمی برنامه احراز هویت را وارد کنید.',
            'code.max' => 'کد واردشده معتبر نیست.',
        ]);

        $admin = $request->user();

        if (! $admin->hasPendingTwoFactorSetup()) {
            return redirect()
                ->route('admin.two-factor.show')
                ->withErrors(['code' => 'ابتدا روی «فعال‌سازی ورود دومرحله‌ای» بزنید.']);
        }

        if (! $twoFactor->verifyCode((string) $admin->two_factor_secret, (string) $validated['code'])) {
            return back()
                ->withErrors(['code' => 'کد ۶ رقمی نادرست است. ساعت گوشی یا کامپیوتر را بررسی کنید و دوباره وارد کنید.'])
                ->withInput();
        }

        $plainCodes = $twoFactor->generateRecoveryCodes();

        $admin->forceFill([
            'two_factor_recovery_codes' => $twoFactor->hashRecoveryCodes($plainCodes),
            'two_factor_confirmed_at' => now(),
        ])->save();

        $audit->record(null, $admin, 'admin.two_factor.enabled', $admin);

        return redirect()
            ->route('admin.two-factor.show')
            ->with('status', 'ورود دومرحله‌ای فعال شد.')
            ->with('two_factor_recovery_codes', $plainCodes);
    }

    /**
     * Disable two-factor authentication after confirming the current password.
     */
    public function disable(Request $request, AuditLogger $audit): RedirectResponse
    {
        $request->validate([
            'password' => ['required', 'current_password'],
        ], [
            'password.required' => 'برای غیرفعال کردن، رمز عبور فعلی را وارد کنید.',
            'password.current_password' => 'رمز عبور فعلی درست نیست.',
        ]);

        $admin = $request->user();

        if (! $admin->hasTwoFactorEnabled()) {
            return redirect()
                ->route('admin.two-factor.show')
                ->with('status', 'ورود دومرحله‌ای فعال نیست.');
        }

        $admin->forceFill([
            'two_factor_secret' => null,
            'two_factor_recovery_codes' => null,
            'two_factor_confirmed_at' => null,
        ])->save();

        $audit->record(null, $admin, 'admin.two_factor.disabled', $admin);

        return redirect()
            ->route('admin.two-factor.show')
            ->with('status', 'ورود دومرحله‌ای غیرفعال شد.');
    }
}
