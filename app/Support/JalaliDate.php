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
     * Persian weekday names keyed by Carbon dayOfWeek (0 = Sunday).
     *
     * @var array<int, string>
     */
    private const WEEKDAYS = [
        0 => 'یکشنبه',
        1 => 'دوشنبه',
        2 => 'سه‌شنبه',
        3 => 'چهارشنبه',
        4 => 'پنجشنبه',
        5 => 'جمعه',
        6 => 'شنبه',
    ];

    /**
     * Get the Persian weekday name of the given date.
     */
    public static function weekdayName(CarbonInterface|string $date): string
    {
        return self::WEEKDAYS[self::toCarbon($date)->dayOfWeek] ?? '';
    }

    /**
     * Convert a Gregorian date to the Solar Hijri calendar.
     *
     * @return array{0: int, 1: int, 2: int}
     */
    public static function parts(CarbonInterface|string $date): array
    {
        $carbon = self::toCarbon($date);

        return self::toJalali(
            (int) $carbon->format('Y'),
            (int) $carbon->format('n'),
            (int) $carbon->format('j'),
        );
    }

    /**
     * Format a date with Persian digits and Solar Hijri tokens.
     *
     * Tokens: {Y} year, {y} short year, {m} month number, {n} month number without padding,
     * {d} zero-padded day, {j} day, {M} month name, {l} weekday name, {H} hour, {i} minute.
     */
    public static function format(CarbonInterface|string $date, string $pattern = '{Y}/{m}/{d}'): string
    {
        $carbon = self::toCarbon($date);
        [$year, $month, $day] = self::parts($carbon);

        return PersianDigits::of(strtr($pattern, [
            '{Y}' => (string) $year,
            '{y}' => substr((string) $year, -2),
            '{m}' => sprintf('%02d', $month),
            '{n}' => (string) $month,
            '{d}' => sprintf('%02d', $day),
            '{j}' => (string) $day,
            '{M}' => self::MONTHS[$month],
            '{l}' => self::weekdayName($carbon),
            '{H}' => $carbon->format('H'),
            '{i}' => $carbon->format('i'),
        ]));
    }

    /**
     * Parse a Gregorian or Solar Hijri date input such as 2026-12-31 or ۱۴۰۵/۱۰/۱۰.
     */
    public static function parse(?string $value): ?Carbon
    {
        $raw = trim((string) $value);

        if ($raw === '') {
            return null;
        }

        $normalized = str_replace(['-', '.'], '/', trim(PersianDigits::toLatin($raw)));

        if (! preg_match('/^(\d{4})\/(\d{1,2})\/(\d{1,2})$/', $normalized, $matches)) {
            try {
                return Carbon::parse($raw)->startOfDay();
            } catch (\Throwable) {
                return null;
            }
        }

        $year = (int) $matches[1];
        $month = (int) $matches[2];
        $day = (int) $matches[3];

        if ($year >= 1700) {
            return checkdate($month, $day, $year) ? Carbon::create($year, $month, $day)->startOfDay() : null;
        }

        if ($month < 1 || $month > 12 || $day < 1 || $day > 31) {
            return null;
        }

        [$gy, $gm, $gd] = self::toGregorian($year, $month, $day);

        return checkdate($gm, $gd, $gy) ? Carbon::create($gy, $gm, $gd)->startOfDay() : null;
    }

    private static function toCarbon(CarbonInterface|string $date): CarbonInterface
    {
        return $date instanceof CarbonInterface ? $date : Carbon::parse($date);
    }

    /**
     * @return array{0: int, 1: int, 2: int}
     */
    private static function toGregorian(int $jy, int $jm, int $jd): array
    {
        $jy += 1595;
        $days = -355668 + (365 * $jy) + (intdiv($jy, 33) * 8) + intdiv(($jy % 33) + 3, 4) + $jd
            + ($jm < 7 ? ($jm - 1) * 31 : (($jm - 7) * 30) + 186);

        $gy = 400 * intdiv($days, 146097);
        $days %= 146097;

        if ($days > 36524) {
            $gy += 100 * intdiv(--$days, 36524);
            $days %= 36524;

            if ($days >= 365) {
                $days++;
            }
        }

        $gy += 4 * intdiv($days, 1461);
        $days %= 1461;

        if ($days > 365) {
            $gy += intdiv($days - 1, 365);
            $days = ($days - 1) % 365;
        }

        $gd = $days + 1;
        $leap = ($gy % 4 === 0 && $gy % 100 !== 0) || ($gy % 400 === 0);
        $monthDays = [0, 31, $leap ? 29 : 28, 31, 30, 31, 30, 31, 31, 30, 31, 30, 31];
        $gm = 0;

        while ($gm < 13 && $gd > $monthDays[$gm]) {
            $gd -= $monthDays[$gm];
            $gm++;
        }

        return [$gy, $gm, $gd];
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
