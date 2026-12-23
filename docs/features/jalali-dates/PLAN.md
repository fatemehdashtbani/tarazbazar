# Jalali Dates Everywhere — Plan

1. Add weekday names and the `{l}` token to `JalaliDate`.
2. Add the Jalali date box to the shared panel header.
3. Convert report and audit-log date inputs to text fields with Jalali values; return Jalali `from` and `to` from controllers.
4. Convert all remaining Blade date formats and CSV date columns to `JalaliDate::format()`.
5. Convert the expiry date shown in audit-log details to Jalali.
6. Add tests and update existing expectations.
