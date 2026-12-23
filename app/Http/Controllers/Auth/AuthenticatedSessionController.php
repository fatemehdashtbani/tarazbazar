<?php

namespace App\Http\Controllers\Auth;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->session()->forget(['auth.two_factor.user_id', 'auth.two_factor.remember']);

        $twoFactorRequired = $request->authenticate();

        $request->session()->regenerate();

        if ($twoFactorRequired) {
            return redirect()->route('two-factor.challenge');
        }

        $user = $request->user();

        if ($user !== null) {
            $user->forceFill(['last_login_at' => now()])->save();

            if ($user->mustChangePassword()) {
                return redirect()->route('password.change.edit');
            }
        }

        return redirect()->intended(match ($user?->role) {
            UserRole::Admin => route('admin.dashboard'),
            UserRole::Seller => route('seller.dashboard'),
            UserRole::Customer => route('storefront'),
            default => '/',
        });
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
