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
}
