<?php

namespace App\Support;

use Illuminate\Support\Carbon;

/**
 * Date ranges available for platform sales figures.
 */
class SalesDateRange
{
    /**
     * @var array<string, string>
     */
    public const OPTIONS = [
        'today' => 'امروز',
        'week' => 'این هفته',
        'month' => 'این ماه',
        'year' => 'امسال',
    ];

    /**
     * Return the given range when it is valid, or an empty string.
     */
    public static function normalize(mixed $range): string
    {
        $range = (string) $range;

        return array_key_exists($range, self::OPTIONS) ? $range : '';
    }

    /**
     * Get the first moment of the given range, or null for all times.
     */
    public static function from(string $range): ?Carbon
    {
        return match ($range) {
            'today' => now()->startOfDay(),
            'week' => now()->startOfWeek(Carbon::SATURDAY),
            'month' => now()->startOfMonth(),
            'year' => now()->startOfYear(),
            default => null,
        };
    }
}
