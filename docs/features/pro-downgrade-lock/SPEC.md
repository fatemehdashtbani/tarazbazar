# Pro Downgrade Lock — Spec

- Moving a store from Pro to Free (automatic expiry job or manual admin change) only changes `plan` and clears `pro_expires_at`.
- Products, invoices, members and other records are never deleted or reduced.
- The Free plan limits still apply to new records through `PlanLimitService` (for example, no new members and no new products above the limit).
- `PlanLimitService::hasLockedProData(Store)` detects a Free store that still holds more data than the Free plan allows.
- The seller panel shows a banner for such a store: the Pro data is preserved, only adding new items above the Free limits is locked, with a link to “ارتقای اشتراک”.
- Existing records stay visible and editable; the team page still shows all members.

## Tests

- `tests/Feature/Admin/ProDowngradeLockTest.php`
