# Platform Admin — Dashboard & Store Management — Plan

## Application

- `Admin\DashboardController@index` loads stores with `withCount(['products', 'invoices'])` and summary stats.
- `Admin\StoreController` exposes `updateStatus`, `updatePlan`, and `destroy`.
- `StoreService` owns `updateStatus()`, `updatePlan()`, and `delete()`; `delete()` throws `ValidationException` when invoices exist.
- FormRequests `UpdateStoreStatusRequest` / `UpdateStorePlanRequest` validate the enum values and authorize the admin role.
- Routes live under `auth` + `role:admin`, prefixed `/admin`, named `admin.*`.

## Views

- `layouts/admin.blade.php`: Tailwind v4 shell with sidebar navigation, top bar, flash messages, dark-mode variants, and the same conditional Vite include used by `welcome.blade.php`.
- `admin/dashboard.blade.php`: summary cards and stores table with plan/status badges and action forms (status toggle, plan select, delete).
- Existing `admin/dashboard` heading text is preserved because the Phase 1 login test asserts it.

## TDD Order

1. RED tests for dashboard listing/counts, store status suspension and reactivation effects, plan upgrade, delete-with-invoices rejection, delete success, role refusals, guest redirect, and status validation.
2. Controllers, service, requests, routes, layout, and dashboard view.
3. Full suite and Pint.
