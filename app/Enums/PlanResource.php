<?php

namespace App\Enums;

enum PlanResource: string
{
    case Products = 'products';
    case Invoices = 'invoices';
    case Categories = 'categories';
    case Customers = 'customers';
    case Members = 'members';

    /**
     * Get the Persian label of the resource.
     */
    public function label(): string
    {
        return match ($this) {
            self::Products => 'محصول',
            self::Invoices => 'فاکتور',
            self::Categories => 'دسته‌بندی',
            self::Customers => 'مشتری',
            self::Members => 'عضو',
        };
    }

    /**
     * Get the validation error key used when the limit is reached.
     */
    public function errorKey(): string
    {
        return match ($this) {
            self::Products => 'product',
            self::Invoices => 'invoice',
            self::Categories => 'category',
            self::Customers => 'customer',
            self::Members => 'member',
        };
    }

    /**
     * Get the Persian message shown when the free plan limit is reached.
     */
    public function limitReachedMessage(int $limit): string
    {
        return match ($this) {
            self::Products => sprintf(
                'به سقف %d کالا در پلن رایگان رسیده‌اید. برای افزودن کالای بیشتر به پلن ویژه ارتقا دهید.',
                $limit,
            ),
            self::Invoices => sprintf(
                'به سقف %d فاکتور در پلن رایگان رسیده‌اید. برای ثبت فاکتور بیشتر به پلن ویژه ارتقا دهید.',
                $limit,
            ),
            self::Categories => sprintf(
                'به سقف %d دسته‌بندی در پلن رایگان رسیده‌اید. برای ایجاد دسته‌بندی بیشتر به پلن ویژه ارتقا دهید.',
                $limit,
            ),
            self::Customers => sprintf(
                'به سقف %d مشتری در پلن رایگان رسیده‌اید. برای افزودن مشتری بیشتر به پلن ویژه ارتقا دهید.',
                $limit,
            ),
            self::Members => 'افزودن اعضا فقط در پلن ویژه (Pro) فعال است. برای افزودن عضو به پلن ویژه ارتقا دهید.',
        };
    }
}
