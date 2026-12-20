<?php

namespace App\Services;

use App\Enums\UserRole;
use App\Models\User;

class AdminUserService
{
    public function __construct(private readonly AuditLogger $audit) {}

    /**
     * Create a new platform admin account.
     *
     * @param  array{name: string, phone: string, email: string, password: string}  $data
     */
    public function create(array $data, User $actor): User
    {
        $admin = User::create([
            'name' => $data['name'],
            'phone' => $data['phone'],
            'email' => $data['email'],
            'password' => $data['password'],
            'role' => UserRole::Admin,
            'store_id' => null,
        ]);

        $this->audit->record(null, $actor, 'admin.created', $admin, [
            'admin_id' => $admin->getKey(),
            'email' => $admin->email,
        ]);

        return $admin;
    }
}
