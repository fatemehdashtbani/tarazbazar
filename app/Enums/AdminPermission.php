<?php

namespace App\Enums;

enum AdminPermission: string
{
    case Stores = 'stores';
    case Plans = 'plans';
    case Support = 'support';
    case Testimonials = 'testimonials';
    case Reports = 'reports';
    case Notifications = 'notifications';
    case AuditLogs = 'audit_logs';
    case System = 'system';

    /**
     * Get the Persian label of the permission.
     */
    public function label(): string
    {
        return match ($this) {
            self::Stores => 'فروشگاه‌ها',
            self::Plans => 'پلن‌ها و پرداخت‌ها',
            self::Support => 'تیکت‌های پشتیبانی',
            self::Testimonials => 'نظرات مشتریان',
            self::Reports => 'گزارش مالی',
            self::Notifications => 'اعلان‌ها',
            self::AuditLogs => 'گزارش رویدادها',
            self::System => 'سلامت سیستم',
        };
    }

    /**
     * Get a short Persian description of what the permission allows.
     */
    public function description(): string
    {
        return match ($this) {
            self::Stores => 'مشاهده جزئیات، تعلیق، تغییر پلن، تغییر نشانی و حذف فروشگاه‌ها',
            self::Plans => 'ویرایش محدودیت‌ها و قیمت، دوره آزمایشی، کدهای تخفیف و خروجی پرداخت‌ها',
            self::Support => 'مشاهده، پاسخ، پیوست و یادداشت داخلی تیکت‌ها',
            self::Testimonials => 'تأیید یا رد نظرات مشتریان',
            self::Reports => 'مشاهده و خروجی گزارش مالی',
            self::Notifications => 'تیکت‌های طولانی‌شده و اشتراک‌های نزدیک انقضا',
            self::AuditLogs => 'مشاهده گزارش رویدادهای پلتفرم',
            self::System => 'پاک‌سازی کش و بکاپ‌گیری',
        };
    }
}
