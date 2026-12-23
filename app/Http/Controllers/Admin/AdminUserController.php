<?php

namespace App\Http\Controllers\Admin;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ResetAdminPasswordRequest;
use App\Http\Requests\Admin\StoreAdminRequest;
use App\Http\Requests\Admin\UpdateAdminRequest;
use App\Models\User;
use App\Services\AdminUserService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminUserController extends Controller
{
    /**
     * Display the platform admins and the form to add a new admin.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));

        $admins = User::query()
            ->where('role', UserRole::Admin)
            ->when($search !== '', fn ($query) => $query->where(function ($query) use ($search): void {
                $query->where('name', 'like', '%'.$search.'%')
                    ->orWhere('email', 'like', '%'.$search.'%')
                    ->orWhere('phone', 'like', '%'.$search.'%');
            }))
            ->withCount('auditLogs')
            ->withMax('auditLogs as last_activity_at', 'created_at')
            ->orderBy('id')
            ->get();

        return view('admin.admins.index', [
            'admins' => $admins,
            'search' => $search,
        ]);
    }

    /**
     * Create a new platform admin account with full admin access.
     */
    public function store(StoreAdminRequest $request, AdminUserService $admins): RedirectResponse
    {
        $admins->create($request->validated(), $request->user());

        return redirect()
            ->route('admin.admins.index')
            ->with('status', 'مدیر جدید اضافه شد.');
    }

    /**
     * Display the given admin profile and activity history.
     */
    public function show(User $admin): View
    {
        $this->ensureAdmin($admin);

        return view('admin.admins.show', [
            'admin' => $admin,
            'logs' => $admin->auditLogs()
                ->with('store')
                ->latest()
                ->paginate(15)
                ->withQueryString(),
        ]);
    }

    /**
     * Show the form for editing the given admin account.
     */
    public function edit(User $admin): View
    {
        $this->ensureAdmin($admin);

        return view('admin.admins.edit', [
            'admin' => $admin,
        ]);
    }

    /**
     * Update the profile details of the given admin account.
     */
    public function update(UpdateAdminRequest $request, User $admin, AdminUserService $admins): RedirectResponse
    {
        $this->ensureAdmin($admin);

        $admins->update($admin, $request->validated(), $request->user());

        return redirect()
            ->route('admin.admins.show', $admin)
            ->with('status', 'اطلاعات مدیر به‌روزرسانی شد.');
    }

    /**
     * Reset the password of the given admin account.
     */
    public function resetPassword(ResetAdminPasswordRequest $request, User $admin, AdminUserService $admins): RedirectResponse
    {
        $this->ensureAdmin($admin);

        $admins->resetPassword($admin, $request->validated('password'), $request->user());

        return redirect()
            ->route('admin.admins.show', $admin)
            ->with('status', 'رمز عبور مدیر بازنشانی شد.');
    }

    /**
     * Delete the given admin account.
     */
    public function destroy(Request $request, User $admin, AdminUserService $admins): RedirectResponse
    {
        $this->ensureAdmin($admin);

        $admins->delete($admin, $request->user());

        return redirect()
            ->route('admin.admins.index')
            ->with('status', 'مدیر حذف شد.');
    }

    /**
     * Refuse a non-admin user id passed to an admin management route.
     */
    private function ensureAdmin(User $admin): void
    {
        abort_unless($admin->role === UserRole::Admin, 404);
    }
}
