<?php

namespace App\Http\Controllers\Admin;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreAdminRequest;
use App\Models\User;
use App\Services\AdminUserService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AdminUserController extends Controller
{
    /**
     * Display the platform admins and the form to add a new admin.
     */
    public function index(): View
    {
        $admins = User::query()
            ->where('role', UserRole::Admin)
            ->withCount('auditLogs')
            ->withMax('auditLogs as last_activity_at', 'created_at')
            ->orderBy('id')
            ->get();

        return view('admin.admins.index', [
            'admins' => $admins,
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
        abort_unless($admin->role === UserRole::Admin, 404);

        return view('admin.admins.show', [
            'admin' => $admin,
            'logs' => $admin->auditLogs()
                ->with('store')
                ->latest()
                ->paginate(15)
                ->withQueryString(),
        ]);
    }
}
