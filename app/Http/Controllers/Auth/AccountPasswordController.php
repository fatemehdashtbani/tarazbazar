<?php

namespace App\Http\Controllers\Auth;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\UpdatePasswordRequest;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AccountPasswordController extends Controller
{
    /**
     * Display the password change form.
     */
    public function edit(Request $request): View
    {
        return view('auth.change-password', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Save the new password and clear the forced-change flag.
     */
    public function update(UpdatePasswordRequest $request, AuditLogger $audit): RedirectResponse
    {
        $user = $request->user();

        $user->update([
            'password' => $request->validated('password'),
            'must_change_password' => false,
        ]);

        $audit->record($user->store, $user, 'user.password.changed', $user);

        return redirect()
            ->route(match ($user->role) {
                UserRole::Admin => 'admin.dashboard',
                UserRole::Seller => 'seller.dashboard',
                UserRole::Customer => 'storefront',
            })
            ->with('status', 'رمز عبور تغییر کرد.');
    }
}
