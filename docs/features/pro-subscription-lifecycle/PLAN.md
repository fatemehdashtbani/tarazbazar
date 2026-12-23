# Pro Subscription Lifecycle — Plan

1. Add `pro_expiry_warned_at` to `stores`.
2. Add `ProExpiryWarningNotification` and its email view.
3. Add `WarnExpiringProSubscriptions` and `DowngradeExpiredProStores` jobs.
4. Register both jobs in `routes/console.php` with a daily schedule.
5. Clear `pro_expiry_warned_at` when Pro is activated or extended.
6. Add audit labels/details and event report grouping.
7. Add tests and docs.
