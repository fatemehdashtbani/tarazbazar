<?php

namespace Tests\Unit;

use App\Support\JalaliDate;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class JalaliDateTest extends TestCase
{
    public function test_converts_gregorian_dates_to_solar_hijri_with_persian_digits(): void
    {
        $this->assertSame('۱۴۰۳/۰۱/۰۱', JalaliDate::format(Carbon::parse('2024-03-20'), '{Y}/{m}/{d}'));
        $this->assertSame('۱ فروردین', JalaliDate::format(Carbon::parse('2024-03-20'), '{j} {M}'));
        $this->assertSame('آذر ۱۴۰۵', JalaliDate::format(Carbon::parse('2026-12-17'), '{M} {Y}'));
        $this->assertSame('چهارشنبه', JalaliDate::weekdayName(Carbon::parse('2024-03-20')));
        $this->assertSame('سه‌شنبه', JalaliDate::format(Carbon::parse('2026-12-22'), '{l}'));
    }
}
