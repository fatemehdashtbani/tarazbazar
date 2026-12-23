# Pro Subscription Lifecycle — Spec

## Scheduled jobs

- `WarnExpiringProSubscriptions` runs daily from `routes/console.php`.
  - Finds Pro stores whose `pro_expires_at` is in the future and within 7 days, and that have no `pro_expiry_warned_at`.
  - Sends `ProExpiryWarningNotification` by email to every store owner with an email address.
  - Sets `pro_expiry_warned_at` so the warning is sent once per expiry period.
  - Records `store.pro.expiry_warning_sent` in `audit_logs`.
- `DowngradeExpiredProStores` runs daily from `routes/console.php`.
  - Finds Pro stores with `pro_expires_at` in the past.
  - Sets `plan = free`, clears `pro_expires_at` and `pro_expiry_warned_at`.
  - Records `store.plan.expired` in `audit_logs`.

## Reset of warning flag

- Activating a trial, changing a store to Pro, or a successful Pro payment clears `pro_expiry_warned_at`.
- The email contains the store name, the Solar Hijri expiry date and a link to the seller upgrade page.

## Event report

- `store.plan.expired` and `store.pro.expiry_warning_sent` are listed in the store event group with Persian labels and details.

## Tests

- `tests/Feature/Admin/ProSubscriptionLifecycleTest.php` (warning and downgrade jobs).
