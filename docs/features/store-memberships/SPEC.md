# Store Memberships & Access Control — SPEC

Source: `docs/SRS.md` section 3 (ACL-001 to ACL-009) and section 7.1 (`user_store_memberships`, `audit_logs`).

## Goal

One store can have many users. One user can belong to many stores. Each user has one role per store. Routes check permissions, not only roles.

## Data

| Table | Columns |
| --- | --- |
| `store_memberships` | `id`, `store_id`, `user_id`, `role`, `created_at`, `updated_at`; unique `(store_id, user_id)` |
| `audit_logs` | `id`, `store_id`, `actor_id`, `action`, `subject_type`, `subject_id`, `meta` (json), `created_at` |

- `users.store_id` stays as the **active store** of the panel. It is not the source of truth for membership.
- Existing sellers are backfilled as `owner` in the migration.

## Roles (ACL-001 to ACL-005)

| Role | Value | Persian label |
| --- | --- | --- |
| Owner | `owner` | مالک |
| Manager | `manager` | مدیر فروشگاه |
| Accountant | `accountant` | حسابدار |
| Inventory Manager | `inventory` | مدیر انبار |

- Ownership is a membership with the `owner` role. It is separate from a normal membership.
- A store always has at least one owner (ACL-009).

## Permissions

| Permission | Owner | Manager | Accountant | Inventory |
| --- | --- | --- | --- | --- |
| `settings.view` | ✓ | ✓ | — | — |
| `settings.manage` | ✓ | — | — | — |
| `members.view` | ✓ | ✓ | — | — |
| `members.manage` | ✓ | — | — | — |
| `products.view` | ✓ | ✓ | ✓ | ✓ |
| `products.create` | ✓ | ✓ | — | — |
| `products.update` | ✓ | ✓ | — | ✓ |
| `products.delete` | ✓ | ✓ | — | — |
| `orders.view` | ✓ | ✓ | ✓ | ✓ |
| `orders.update` | ✓ | ✓ | — | — |
| `inventory.view` | ✓ | ✓ | ✓ | ✓ |
| `inventory.manage` | ✓ | ✓ | — | ✓ |
| `accounting.view` | ✓ | ✓ | ✓ | — |
| `accounting.post` | ✓ | — | ✓ | — |
| `reports.financial` | ✓ | — | ✓ | — |
| `subscription.manage` | ✓ | — | — | — |

The role to permission map lives in `App\Enums\StoreRole::permissions()`. Routes use `App\Enums\StorePermission`, so a role is never the only check in code.

## API / routes

| Method | URI | Name | Permission |
| --- | --- | --- | --- |
| GET | `/seller/team` | `seller.team.index` | `members.view` |
| POST | `/seller/team` | `seller.team.store` | `members.manage` |
| PATCH | `/seller/team/{membership}` | `seller.team.update` | `members.manage` |
| DELETE | `/seller/team/{membership}` | `seller.team.destroy` | `members.manage` |

Middleware `store.permission:<permission>` resolves the active store from `users.store_id`, finds the membership, and aborts `403` when the permission is missing.

Existing seller routes use it:

| Route | Permission |
| --- | --- |
| `seller.products.index`, `seller.products.show` | `products.view` |
| `seller.products.create`, `seller.products.store` | `products.create` |
| `seller.products.edit`, `seller.products.update`, `seller.products.visibility.update` | `products.update` |
| `seller.products.destroy` | `products.delete` |
| `seller.invoices.index`, `seller.invoices.show` | `accounting.view` |
| `seller.invoices.create`, `seller.invoices.store` | `accounting.post` |
| `seller.dashboard` | any membership |

## Rules

- A non-member of the active store gets `403`, even when `users.store_id` points to that store.
- A membership of another store bound to `{membership}` returns `404` (ACL-007).
- Adding a member needs an email of an existing user. An unknown email returns a validation error on `email`: “کاربری با این ایمیل یافت نشد.”
- A new member gets role `manager`, `accountant`, or `inventory`. `owner` is not assignable from this screen.
- When the added user has no active store, their account becomes `seller` with `store_id` set to this store. A platform admin cannot be added.
- Removing a member or changing a role is refused for the last owner (ACL-009).
- Role change and member removal write an `audit_logs` row with actor, store, action and old/new role (ACL-008, AUDIT-002, AUDIT-003).
- No password, token or secret is written to `audit_logs` (AUDIT-005).

## Out of Scope (this phase)

- Email invitations and accepting an invitation (UC-003). Members are added only when they already have an account.
- Ownership transfer screen. The last owner is protected, but transfer is a follow-up.
- Per-user extra permissions on top of the role.
- A store switcher for users that belong to more than one store.
