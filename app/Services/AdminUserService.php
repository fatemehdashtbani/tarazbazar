<?php

namespace App\Services;

use App\Enums\AdminPermission;
use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Validation\ValidationException;

class AdminUserService
{
    public function __construct(private readonly AuditLogger $audit) {}

    /**
     * Create a new platform admin account with full or limited access.
     *
     * @param  array{name: string, phone: string, email: string, password: string, access_level?: string, permissions?: array<int, string>}  $data
     */
    public function create(array $data, User $actor): User
    {
        $access = $this->accessAttributes($data, null, $actor);

        $admin = User::create([
            'name' => $data['name'],
            'phone' => $data['phone'],
            'email' => $data['email'],
            'password' => $data['password'],
            'role' => UserRole::Admin,
            'store_id' => null,
            'is_super_admin' => $access['is_super_admin'],
            'admin_permissions' => $access['admin_permissions'],
        ]);

        $this->audit->record(null, $actor, 'admin.created', $admin, [
            'admin_id' => $admin->getKey(),
            'email' => $admin->email,
            'access_level' => $access['is_super_admin'] ? 'full' : 'limited',
            'permissions' => $access['admin_permissions'] ?? [],
        ]);

        return $admin;
    }

    /**
     * Update the profile details and access level of an existing admin account.
     *
     * @param  array{name: string, phone: string, email: string, access_level?: string, permissions?: array<int, string>}  $data
     */
    public function update(User $admin, array $data, User $actor): User
    {
        $changed = [];

        foreach (['name', 'phone', 'email'] as $field) {
            if (array_key_exists($field, $data) && (string) $admin->{$field} !== (string) $data[$field]) {
                $changed[] = $field;
            }
        }

        $access = $this->accessAttributes($data, $admin, $actor);

        if ((bool) $admin->is_super_admin !== $access['is_super_admin'] || ($admin->admin_permissions ?? []) !== $access['admin_permissions']) {
            $changed[] = 'access_level';
        }

        $admin->update([
            'name' => $data['name'],
            'phone' => $data['phone'],
            'email' => $data['email'],
            'is_super_admin' => $access['is_super_admin'],
            'admin_permissions' => $access['admin_permissions'],
        ]);

        $this->audit->record(null, $actor, 'admin.updated', $admin, [
            'admin_id' => $admin->getKey(),
            'email' => $admin->email,
            'fields' => $changed,
            'access_level' => $access['is_super_admin'] ? 'full' : 'limited',
            'permissions' => $access['admin_permissions'] ?? [],
        ]);

        return $admin;
    }

    /**
     * Set a new password for the given admin account.
     */
    public function resetPassword(User $admin, string $password, User $actor): void
    {
        $admin->update(['password' => $password]);

        $this->audit->record(null, $actor, 'admin.password_reset', $admin, [
            'admin_id' => $admin->getKey(),
            'email' => $admin->email,
        ]);
    }

    /**
     * Delete an admin account. An admin cannot delete themselves or the last super admin.
     */
    public function delete(User $admin, User $actor): void
    {
        if ($admin->is($actor)) {
            throw ValidationException::withMessages([
                'admin' => 'نمی‌توانید حساب مدیر خودتان را حذف کنید.',
            ]);
        }

        if ($admin->isSuperAdmin() && User::query()->where('role', UserRole::Admin)->where('is_super_admin', true)->count() <= 1) {
            throw ValidationException::withMessages([
                'admin' => 'آخرین مدیر کل پلتفرم را نمی‌توان حذف کرد.',
            ]);
        }

        $meta = [
            'admin_id' => $admin->getKey(),
            'name' => $admin->name,
            'email' => $admin->email,
        ];

        $admin->delete();

        $this->audit->record(null, $actor, 'admin.deleted', null, $meta);
    }

    /**
     * Build the super admin flag and permission list from the submitted access fields.
     *
     * @param  array<string, mixed>  $data
     * @return array{is_super_admin: bool, admin_permissions: array<int, string>|null}
     */
    private function accessAttributes(array $data, ?User $target, ?User $actor): array
    {
        $level = (string) ($data['access_level'] ?? 'full');

        if ($level !== 'limited') {
            return ['is_super_admin' => true, 'admin_permissions' => null];
        }

        if ($target !== null && $actor !== null && $target->is($actor)) {
            throw ValidationException::withMessages([
                'access_level' => 'نمی‌توانید سطح دسترسی حساب خودتان را محدود کنید.',
            ]);
        }

        $valid = array_map(fn (AdminPermission $permission): string => $permission->value, AdminPermission::cases());
        $permissions = array_values(array_unique(array_intersect(
            array_map('strval', (array) ($data['permissions'] ?? [])),
            $valid,
        )));

        if ($permissions === []) {
            throw ValidationException::withMessages([
                'permissions' => 'حداقل یک بخش را برای دسترسی این مدیر انتخاب کنید.',
            ]);
        }

        return ['is_super_admin' => false, 'admin_permissions' => $permissions];
    }
}
