<?php

namespace App\Support;

use Carbon\CarbonInterface;
use Illuminate\Support\Carbon;

class JalaliDate
{
    /**
     * Persian month names for the Solar Hijri calendar.
     *
     * @var array<int, string>
     */
    private const MONTHS = [
        1 => 'فروردین',
        2 => 'اردیبهشت',
        3 => 'خرداد',
        4 => 'تیر',
        5 => 'مرداد',
        6 => 'شهریور',
        7 => 'مهر',
        8 => 'آبان',
        9 => 'آذر',
        10 => 'دی',
        11 => 'بهمن',
        12 => 'اسفند',
    ];

    /**
     * Convert a Gregorian date to the Solar Hijri calendar.
     *
     * @return array{0: int, 1: int, 2: int}
     */
    public static function parts(CarbonInterface|string $date): array
    {
        $carbon = $date instanceof CarbonInterface ? $date : Carbon::parse($date);

        return self::toJalali(
            (int) $carbon->format('Y'),
            (int) $carbon->format('n'),
            (int) $carbon->format('j'),
        );
    }

    /**
     * Format a date with Persian digits and Solar Hijri tokens.
     *
     * Tokens: {Y} year, {y} short year, {m} month number, {d} day,
     * {M} month name, {H} hour, {i} minute.
     */
    public static function format(CarbonInterface|string $date, string $pattern = '{Y}/{m}/{d}'): string
    {
        $carbon = $date instanceof CarbonInterface ? $date : Carbon::parse($date);
        [$year, $month, $day] = self::parts($carbon);

        return PersianDigits::of(strtr($pattern, [
            '{Y}' => (string) $year,
            '{y}' => substr((string) $year, -2),
            '{m}' => sprintf('%02d', $month),
            '{n}' => (string) $month,
            '{d}' => sprintf('%02d', $day),
            '{j}' => (string) $day,
            '{M}' => self::MONTHS[$month],
            '{H}' => $carbon->format('H'),
            '{i}' => $carbon->format('i'),
        ]));
    }

    /**
     * @return array{0: int, 1: int, 2: int}
     */
    private static function toJalali(int $gy, int $gm, int $gd): array
    {
        $gDaysInMonth = [0, 31, 59, 90, 120, 151, 181, 212, 243, 273, 304, 334];
        $gy2 = $gm > 2 ? $gy + 1 : $gy;

        $days = 355666
            + (365 * $gy)
            + intdiv($gy2 + 3, 4)
            - intdiv($gy2 + 99, 100)
            + intdiv($gy2 + 399, 400)
            + $gd
            + $gDaysInMonth[$gm - 1];

        $jy = -1595 + (33 * intdiv($days, 12053));
        $days %= 12053;

        $jy += 4 * intdiv($days, 1461);
        $days %= 1461;

        if ($days > 365) {
            $jy += intdiv($days - 1, 365);
            $days = ($days - 1) % 365;
        }

        if ($days < 186) {
            $jm = 1 + intdiv($days, 31);
            $jd = 1 + ($days % 31);
        } else {
            $jm = 7 + intdiv($days - 186, 30);
            $jd = 1 + (($days - 186) % 30);
        }

        return [$jy, $jm, $jd];
    }
}
