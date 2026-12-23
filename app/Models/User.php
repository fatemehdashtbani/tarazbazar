<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Enums\AdminPermission;
use App\Enums\StorePermission;
use App\Enums\StoreRole;
use App\Enums\UserRole;
use App\Notifications\ResetPasswordNotification;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'phone', 'email', 'password', 'role', 'is_super_admin', 'admin_permissions', 'two_factor_secret', 'two_factor_recovery_codes', 'two_factor_confirmed_at', 'store_id', 'suspended_at', 'must_change_password', 'last_login_at'])]
#[Hidden(['password', 'remember_token', 'two_factor_secret', 'two_factor_recovery_codes'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'role' => UserRole::class,
            'is_super_admin' => 'boolean',
            'admin_permissions' => 'array',
            'two_factor_secret' => 'encrypted',
            'two_factor_recovery_codes' => 'array',
            'two_factor_confirmed_at' => 'datetime',
            'suspended_at' => 'datetime',
            'must_change_password' => 'boolean',
            'last_login_at' => 'datetime',
        ];
    }

    /**
     * Determine if an admin suspended this user account.
     */
    public function isSuspended(): bool
    {
        return $this->suspended_at !== null;
    }

    /**
     * Determine if the user must set a new password before using the panel.
     */
    public function mustChangePassword(): bool
    {
        return (bool) $this->must_change_password;
    }

    /**
     * Determine if this admin has confirmed two-factor authentication.
     */
    public function hasTwoFactorEnabled(): bool
    {
        return $this->two_factor_confirmed_at !== null && filled($this->two_factor_secret);
    }

    /**
     * Determine if this admin started the two-factor setup but did not confirm a code yet.
     */
    public function hasPendingTwoFactorSetup(): bool
    {
        return $this->two_factor_confirmed_at === null && filled($this->two_factor_secret);
    }

    /**
     * Determine if this admin has full access to the platform panel.
     */
    public function isSuperAdmin(): bool
    {
        return $this->role === UserRole::Admin && (bool) $this->is_super_admin;
    }

    /**
     * Determine if this admin can access one section of the platform panel.
     */
    public function hasAdminPermission(AdminPermission $permission): bool
    {
        if ($this->role !== UserRole::Admin) {
            return false;
        }

        if ($this->isSuperAdmin()) {
            return true;
        }

        return in_array($permission->value, (array) ($this->admin_permissions ?? []), true);
    }

    /**
     * Get the labels of the limited permissions of this admin.
     *
     * @return array<int, string>
     */
    public function adminPermissionLabels(): array
    {
        $permissions = (array) ($this->admin_permissions ?? []);

        return array_values(array_map(
            fn (AdminPermission $permission): string => $permission->label(),
            array_filter(AdminPermission::cases(), fn (AdminPermission $permission): bool => in_array($permission->value, $permissions, true)),
        ));
    }

    /**
     * @return BelongsTo<Store, $this>
     */
    public function store(): BelongsTo
    {
        return $this->belongsTo(Store::class);
    }

    /**
     * @return HasMany<StoreMembership, $this>
     */
    public function memberships(): HasMany
    {
        return $this->hasMany(StoreMembership::class);
    }

    /**
     * @return HasMany<AuditLog, $this>
     */
    public function auditLogs(): HasMany
    {
        return $this->hasMany(AuditLog::class, 'actor_id');
    }

    /**
     * @return BelongsToMany<Store, $this>
     */
    public function stores(): BelongsToMany
    {
        return $this->belongsToMany(Store::class, 'store_memberships')
            ->withPivot('role')
            ->withTimestamps();
    }

    /**
     * Get the role of this user inside the given store.
     */
    public function storeRole(Store $store): ?StoreRole
    {
        return $this->memberships()
            ->where('store_id', $store->getKey())
            ->first()
            ?->role;
    }

    /**
     * Determine if this user holds the given permission inside the store (ACL-004, ACL-006).
     */
    public function canDoInStore(Store $store, StorePermission $permission): bool
    {
        return $this->storeRole($store)?->can($permission) ?? false;
    }

    /**
     * Send the Persian password reset mail for the given token.
     */
    public function sendPasswordResetNotification($token): void
    {
        $this->notify(new ResetPasswordNotification($token));
    }
}
