# Jalali Dates Everywhere — Spec

## Scope

- Every visible date and date-time in the admin panel, seller panel, customer pages and support tracking page uses the Solar Hijri calendar with Persian digits through `App\Support\JalaliDate`.
- CSV exports show dates in Jalali format. File names stay Gregorian ASCII timestamps.
- `JalaliDate` supports weekday names (`{l}` token and `weekdayName()`).

## Date filters

- Financial report (`/admin/reports`) and event report (`/admin/audit-logs`) show date inputs in Jalali format (`۱۴۰۵/۱۰/۱۰`).
- The filter inputs accept Jalali and Gregorian dates through `JalaliDate::parse()`, so old links and tests with `YYYY-MM-DD` still work.
- Filter values are echoed back in Jalali.

## Top bar date

- The shared panel header (`layouts/panel.blade.php`) shows the Persian weekday, day, month and year next to the theme toggle on every admin and seller page.

## Tests

- `tests/Unit/JalaliDateTest.php`
- `tests/Feature/Admin/JalaliDatesAndAlertsTest.php`
