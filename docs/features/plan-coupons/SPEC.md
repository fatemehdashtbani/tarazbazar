# Coupons and Plan Price History — Spec

## Coupon editing and deletion

- Each coupon row on the admin plans page has “ویرایش” and “حذف” actions in addition to enable/disable.
- Edit page (`/admin/plans/coupons/{coupon}/edit`) changes code, percent, max uses and expiry date.
- Code is trimmed and uppercased; it must be unique among coupons, ignoring the current coupon.
- Delete removes the coupon and records `coupon.deleted`. Payments that used the coupon keep their stored discount amount; the coupon relation becomes null.
- Audit rows: `coupon.updated` and `coupon.deleted`, shown in the finance event group.

## Solar Hijri coupon dates

- Coupon create, edit and list show expiry and creation dates in the Solar Hijri calendar with Persian digits.
- Expiry input accepts Solar Hijri dates such as `۱۴۰۵/۱۰/۱۰` or `1405/10/10`, and also Gregorian `YYYY-MM-DD` dates.
- Invalid dates fail validation with a Persian message. Empty expiry means no expiry.

## Plan price history

- `plan_price_histories` stores plan name, old price in rials, new price in rials, changer and timestamp.
- When the Pro annual price changes on save, a history row is created and `plan.price.updated` is audited. Saving the same price adds no row.
- The plans page lists the latest 20 price changes with Solar Hijri date, old price, new price and changer name.

## Tests

- `tests/Feature/Admin/AdminContentAndBillingExtrasTest.php`.
