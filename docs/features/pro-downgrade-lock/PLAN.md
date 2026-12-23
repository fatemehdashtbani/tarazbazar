# Pro Downgrade Lock — Plan

1. Confirm the downgrade job and `StoreService::updatePlan()` touch only plan fields.
2. Add `PlanLimitService::hasLockedProData()`.
3. Show the lock banner in `layouts/seller.blade.php` with the upgrade link.
4. Add tests that verify data counts survive both automatic and manual downgrades and new creation is blocked.
