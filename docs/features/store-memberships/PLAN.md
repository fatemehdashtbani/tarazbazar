# Store Memberships & Access Control — PLAN

SRS: ACL-001 to ACL-009, AUDIT-001 to AUDIT-005.

## Steps

1. Add `App\Enums\StoreRole` with the Persian labels and the role to permission map.
2. Add `App\Enums\StorePermission` with the operational permission strings.
3. Migrate `store_memberships`, unique on `(store_id, user_id)`, and backfill `users.store_id` rows as `owner`.
4. Migrate `audit_logs`.
5. Add `App\Models\StoreMembership` and `App\Models\AuditLog`.
6. Add `Store::memberships()`, `Store::members()`, `Store::memberFor()`, `Store::owners()`.
7. Add `User::memberships()`, `User::stores()`, `User::storeRole()`, `User::canDoInStore()`.
8. Add `App\Services\AuditLogger` and `App\Services\StoreMembershipService`.
9. Add `App\Http\Middleware\EnsureStorePermission` as `store.permission` and apply it to the seller routes.
10. Add `Seller\TeamController` with index, store, update and destroy, plus the team view and a nav link.
11. Add the owner membership during registration.
12. Attach an owner membership in `UserFactory::seller()` so existing tests keep a real membership.
13. Add feature tests for the matrix, the last-owner rule, cross-store access and the audit log.

## Checks

- `php artisan migrate:fresh --seed` on a scratch SQLite file.
- `php artisan test --compact tests/Feature/Team tests/Feature/Products tests/Feature/Invoices tests/Feature/Auth/RoleAccessTest.php`
- `vendor/bin/pint --dirty --format agent`

## Follow-ups

- Invitations by email (UC-003).
- Ownership transfer screen.
- Store switcher for multi-store users.
- Extend the matrix to warehouse and accounting modules when those routes exist.
