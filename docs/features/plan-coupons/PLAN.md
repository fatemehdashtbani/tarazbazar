# Coupons and Plan Price History — Plan

1. Create the `plan_price_histories` table and `PlanPriceHistory` model.
2. Add `PersianDigits::toLatin()` and `JalaliDate::parse()` for Solar Hijri/Gregorian date input.
3. Add coupon edit, update and delete routes and controller methods with validation, audit rows and expiry parsing.
4. Add the coupon edit view; add edit/delete actions and Solar Hijri dates to the plans page.
5. Record price history and audit rows when the Pro price changes; show history on the plans page.
6. Add audit labels/details and event report grouping.
7. Add tests and docs.
