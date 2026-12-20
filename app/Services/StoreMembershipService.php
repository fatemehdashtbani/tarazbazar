<?php

namespace App\Services;

use App\Enums\PlanResource;
use App\Enums\StoreRole;
use App\Enums\UserRole;
use App\Models\Store;
use App\Models\StoreMembership;
use App\Models\User;
use Illuminate\Validation\ValidationException;

class StoreMembershipService
{
    public function __construct(
        private readonly AuditLogger $audit,
        private readonly PlanLimitService $limits,
    ) {}

    /**
     * Add an existing user to the store with the given role.
     */
    public function add(Store $store, User $actor, string $email, StoreRole $role): StoreMembership
    {
        $user = User::query()->where('email', $email)->first();

        if ($user === null) {
            throw ValidationException::withMessages([
                'email' => 'کاربری با این ایمیل یافت نشد.',
            ]);
        }

        if ($user->role === UserRole::Admin) {
            throw ValidationException::withMessages([
                'email' => 'این حساب مدیر پلتفرم است و نمی‌تواند عضو فروشگاه شود.',
            ]);
        }

        if ($store->memberFor($user) !== null) {
            throw ValidationException::withMessages([
                'email' => 'این کاربر از قبل عضو این فروشگاه است.',
            ]);
        }

        $this->limits->ensureCanCreate($store, PlanResource::Members, $store->memberships()->count());

        $membership = $store->memberships()->create([
            'user_id' => $user->getKey(),
            'role' => $role,
        ]);

        // A user without a panel store needs the seller role to open the panel.
        if ($user->store_id === null) {
            $user->update([
                'role' => UserRole::Seller,
                'store_id' => $store->getKey(),
            ]);
        }

        $this->audit->record($store, $actor, 'member.added', $membership, [
            'user_id' => $user->getKey(),
            'role' => $role->value,
        ]);

        return $membership;
    }

    /**
     * Change the role of a member (ACL-008, ACL-009).
     */
    public function changeRole(Store $store, User $actor, StoreMembership $membership, StoreRole $role): void
    {
        $previous = $membership->role;

        if ($previous === $role) {
            return;
        }

        if ($previous === StoreRole::Owner && $role !== StoreRole::Owner) {
            $this->ensureNotLastOwner($store, 'آخرین مالک فروشگاه را نمی‌توان تغییر نقش داد.');
        }

        $membership->update(['role' => $role]);

        $this->audit->record($store, $actor, 'member.role_changed', $membership, [
            'user_id' => $membership->user_id,
            'from' => $previous->value,
            'to' => $role->value,
        ]);
    }

    /**
     * Remove a member from the store (ACL-008, ACL-009).
     */
    public function remove(Store $store, User $actor, StoreMembership $membership): void
    {
        if ($membership->role === StoreRole::Owner) {
            $this->ensureNotLastOwner($store, 'آخرین مالک فروشگاه را نمی‌توان حذف کرد.');
        }

        $userId = $membership->user_id;

        $membership->delete();

        $user = User::query()->find($userId);

        // Move the removed user to another store, or back to a plain customer account.
        if ($user !== null && (int) $user->store_id === (int) $store->getKey()) {
            $next = $user->memberships()->first();

            $user->update([
                'store_id' => $next?->store_id,
                'role' => $next === null ? UserRole::Customer : UserRole::Seller,
            ]);
        }

        $this->audit->record($store, $actor, 'member.removed', $membership, [
            'user_id' => $userId,
            'role' => $membership->role->value,
        ]);
    }

    /**
     * Refuse an action that would leave the store without an owner.
     */
    private function ensureNotLastOwner(Store $store, string $message): void
    {
        if ($store->owners()->count() <= 1) {
            throw ValidationException::withMessages([
                'member' => $message,
            ]);
        }
    }
}
