<?php

namespace App\Enums;

enum StoreRole: string
{
    case Owner = 'owner';
    case Manager = 'manager';
    case Accountant = 'accountant';
    case Inventory = 'inventory';

    /**
     * Get the Persian label of the role.
     */
    public function label(): string
    {
        return match ($this) {
            self::Owner => 'مالک',
            self::Manager => 'مدیر فروشگاه',
            self::Accountant => 'حسابدار',
            self::Inventory => 'مدیر انبار',
        };
    }

    /**
     * Get the permissions that the role grants inside one store.
     *
     * @return array<int, StorePermission>
     */
    public function permissions(): array
    {
        return match ($this) {
            self::Owner => StorePermission::cases(),
            self::Manager => [
                StorePermission::SettingsView,
                StorePermission::MembersView,
                StorePermission::ProductsView,
                StorePermission::ProductsCreate,
                StorePermission::ProductsUpdate,
                StorePermission::ProductsDelete,
                StorePermission::OrdersView,
                StorePermission::OrdersUpdate,
                StorePermission::InventoryView,
                StorePermission::InventoryManage,
                StorePermission::AccountingView,
            ],
            self::Accountant => [
                StorePermission::ProductsView,
                StorePermission::OrdersView,
                StorePermission::InventoryView,
                StorePermission::AccountingView,
                StorePermission::AccountingPost,
                StorePermission::ReportsFinancial,
            ],
            self::Inventory => [
                StorePermission::ProductsView,
                StorePermission::ProductsUpdate,
                StorePermission::OrdersView,
                StorePermission::InventoryView,
                StorePermission::InventoryManage,
            ],
        };
    }

    /**
     * Determine if the role grants the given permission.
     */
    public function can(StorePermission $permission): bool
    {
        return in_array($permission, $this->permissions(), true);
    }

    /**
     * Get the roles that an owner can assign to another member.
     *
     * @return array<int, self>
     */
    public static function assignable(): array
    {
        return array_values(array_filter(
            self::cases(),
            fn (self $role): bool => $role !== self::Owner,
        ));
    }
}
