<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateAdminProfileRequest;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Display the logged-in admin profile and recent activity.
     */
    public function show(Request $request): View
    {
        $admin = $request->user();

        return view('admin.profile', [
            'admin' => $admin,
            'logs' => $admin->auditLogs()
                ->with('store')
                ->latest()
                ->paginate(15)
                ->withQueryString(),
        ]);
    }

    /**
     * Update the logged-in admin profile details and optional password.
     */
    public function update(UpdateAdminProfileRequest $request, AuditLogger $audit): RedirectResponse
    {
        $admin = $request->user();
        $changed = [];

        $attributes = [
            'name' => $request->validated('name'),
            'phone' => $request->validated('phone'),
            'email' => $request->validated('email'),
        ];

        foreach ($attributes as $field => $value) {
            if ((string) $admin->{$field} !== (string) $value) {
                $changed[] = $field;
            }
        }

        if (filled($request->validated('password'))) {
            $attributes['password'] = $request->validated('password');
            $changed[] = 'password';
        }

        $admin->update($attributes);

        $audit->record(null, $admin, 'admin.profile.updated', $admin, [
            'fields' => $changed,
        ]);

        return redirect()
            ->route('admin.profile.show')
            ->with('status', 'پروفایل به‌روزرسانی شد.');
    }
}
