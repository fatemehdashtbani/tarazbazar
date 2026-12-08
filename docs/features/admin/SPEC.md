# Platform Admin — Dashboard & Store Management — Spec

Source: `docs/SRS.md` section “Platform Admin (مدیر کل سایت)”.

## Access

- `/admin/dashboard` and all store-management endpoints require `auth` and `role:admin`.
- A seller or customer receives `403 Forbidden`; a guest is redirected to `/login`.
- Only admins can suspend/activate stores, change plans, or delete stores.

## Dashboard

- Lists every registered store with: id, name, plan, status, products count, invoices count.
- Shows platform summary cards: total stores, active stores, pro stores, and total sales revenue.
- Actions per row: Suspend/Activate and Change Plan, plus Delete.

## Rules

- `status` accepts `active` or `suspended`; `plan` accepts `free` or `pro` (validated through the existing enums).
- Suspending a store takes effect immediately: its seller can no longer log in (403) or use seller routes (403, BR-002). Activating restores access.
- A store may be deleted only when it has no invoices. Deletion is refused with `422` and the message “This store has invoices and cannot be deleted because accounting history must be preserved.” (BR-004 / accounting history).
- Deleting a store without invoices cascades its products; its users become store-less (`store_id` null on delete).

## Out of scope

- Deleting stores with invoices via a force-delete/archive flow.
- Billing/invoicing the platform subscriptions themselves.
- Admin user management.
