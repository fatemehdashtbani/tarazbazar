<?php

namespace App\Enums;

enum StorePermission: string
{
    case SettingsView = 'settings.view';
    case SettingsManage = 'settings.manage';
    case MembersView = 'members.view';
    case MembersManage = 'members.manage';
    case ProductsView = 'products.view';
    case ProductsCreate = 'products.create';
    case ProductsUpdate = 'products.update';
    case ProductsDelete = 'products.delete';
    case OrdersView = 'orders.view';
    case OrdersUpdate = 'orders.update';
    case InventoryView = 'inventory.view';
    case InventoryManage = 'inventory.manage';
    case AccountingView = 'accounting.view';
    case AccountingPost = 'accounting.post';
    case ReportsFinancial = 'reports.financial';
    case SubscriptionManage = 'subscription.manage';

    /**
     * Get the Persian label of the permission.
     */
    public function label(): string
    {
        return match ($this) {
            self::SettingsView => 'مشاهده تنظیمات فروشگاه',
            self::SettingsManage => 'ویرایش تنظیمات فروشگاه',
            self::MembersView => 'مشاهده اعضا',
            self::MembersManage => 'مدیریت اعضا و نقش‌ها',
            self::ProductsView => 'مشاهده محصولات',
            self::ProductsCreate => 'افزودن محصول',
            self::ProductsUpdate => 'ویرایش محصول',
            self::ProductsDelete => 'حذف محصول',
            self::OrdersView => 'مشاهده سفارش‌ها',
            self::OrdersUpdate => 'تغییر وضعیت سفارش',
            self::InventoryView => 'مشاهده موجودی',
            self::InventoryManage => 'مدیریت موجودی',
            self::AccountingView => 'مشاهده اسناد مالی',
            self::AccountingPost => 'ثبت اسناد مالی',
            self::ReportsFinancial => 'مشاهده گزارش مالی',
            self::SubscriptionManage => 'مدیریت اشتراک',
        };
    }
}
