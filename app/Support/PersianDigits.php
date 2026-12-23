<?php

namespace App\Support;

class PersianDigits
{
    /**
     * @var array<string, string>
     */
    private const DIGITS = [
        '0' => '۰',
        '1' => '۱',
        '2' => '۲',
        '3' => '۳',
        '4' => '۴',
        '5' => '۵',
        '6' => '۶',
        '7' => '۷',
        '8' => '۸',
        '9' => '۹',
    ];

    public static function of(int|string $value): string
    {
        return strtr((string) $value, self::DIGITS);
    }

    /**
     * Convert Persian and Arabic digits to Latin digits.
     */
    public static function toLatin(int|string $value): string
    {
        return strtr((string) $value, array_flip(self::DIGITS) + [
            '٠' => '0',
            '١' => '1',
            '٢' => '2',
            '٣' => '3',
            '٤' => '4',
            '٥' => '5',
            '٦' => '6',
            '٧' => '7',
            '٨' => '8',
            '٩' => '9',
        ]);
    }
}
