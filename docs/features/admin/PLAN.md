# Platform Admin — Dashboard & Store Management — Plan

## Application

- `Admin\DashboardController@index` loads stores with name/plan/status filters, `withCount(['products', 'invoices'])`, `withSum` of `sell` invoices as `sales_total`, `paginate(10)->withQueryString()`, and platform-wide summary stats. A `range` filter (`today`, `week`, `month`, `year`, or empty) adds a `created_at` lower bound to the revenue total and to each store's `sales_total` through `SalesDateRange`. Extra stats: subscription revenue from `subscription_payments`, Pro conversion percentage, and `followUps['expiring']` for Pro stores expiring within 14 days.
- The dashboard also loads:
  - `salesChart` for `chart=daily` (14 days) or `chart=monthly` (12 months), built in PHP from `sell` invoices (`labels`, `tooltips`, `values`, `mode`) with Solar Hijri labels from `JalaliDate` and rendered as an inline SVG bar chart.
  - `recentInvoices`: latest 10 invoices from all stores with store relation.
  - `alerts`: suspended stores, stores without products (`doesntHave('products')`), and free-plan stores at or above 80% of the product/invoice limits using `PlanLimitService` and `PlanResource::label()`.
- `Admin\StoreController` exposes `show`, `updateStatus`, `updatePlan`, `updateSlug`, `enter`, `leave`, `toggleMemberSuspension`, `forcePasswordChange`, `export`, and `destroy`. `show` loads counts, owners/members with user `stores_count`, `sellerChanges` audit rows by seller actors, products, invoices, sales, purchases, and profit.
- `StoreService::updateStatus()` / `delete()` accept a reason; suspend requires a reason via `UpdateStoreStatusRequest`, delete requires a reason after the invoice check, and both record it in audit meta.
- `StoreController@enter` stores the admin/store pair in the session via `AdminStoreAccess`, refuses suspended stores, and writes `store.entered` through `AuditLogger`. `leave` clears the session access, writes `store.left`, and returns to the store details page.
- `StoreController@export` streams a UTF-8 CSV with BOM (`stores-YYYY-MM-DD.csv`) for the filtered store list (`q`, `plan`, `status`, `range`).
- `StoreService` owns `updateStatus()`, `updatePlan()`, `updateSlug()`, and `delete()`; each writes an audit row with the acting admin and before/after meta. `delete()` throws `ValidationException` when invoices exist and logs `store.deleted` with a null `store_id` and the store name in meta.
- `Admin\ProfileController@show` renders the admin profile and own audit logs; `update()` uses `UpdateAdminProfileRequest` (unique email ignoring self, optional password with current password) and logs `admin.profile.updated`.
- `Admin\TestimonialController`, `Admin\SupportTicketController`, public `SupportTicketController` (including `track()` by tracking code), `Admin\AuditLogController`, `Admin\PlanController` (payment recording resolves and applies an optional coupon inside a transaction, increments `used_count`, and stores `coupon_id` and `discount_amount`), `Admin\SystemController`, and `Auth\AccountPasswordController` implement the new pages and actions. `JalaliDate`, `PlanSettings`, `BackupService`, `AccessDeniedLogger`, `SupportTicketStatus`, and the new models (`SubscriptionPayment`, `Coupon`, `Setting`, `SupportTicket`) support them. `SupportTicket` generates a unique `tracking_code` on creation; `StoreSupportTicketRequest` requires phone and email.
- `EnsurePasswordIsChanged` (`account.active`) blocks suspended users and redirects forced-password users to `/account/password`; middleware and `LoginRequest` write `auth.login_failed`, `auth.login_blocked`, and `access.denied` audit rows.
- `Admin\AdminUserController` lists admins (`withCount('auditLogs')`, last activity via `withMax`), creates a new admin through `AdminUserService` (audit `admin.created`), and shows another admin's profile and activity. `StoreAdminRequest` normalizes phone/email and validates them.
- `AdminStoreAccess` helper reads/writes the session key `admin_store_access`, valid only when the logged-in user is an admin and the stored admin id matches.
- Seller access while impersonating: `EnsureUserHasRole`, `EnsureStoreIsActive`, `EnsureStorePermission`, `ResolvesCurrentStore`, seller requests (`StoreProductRequest`, `UpdateProductVisibilityRequest`, `StoreInvoiceRequest`), `ProductController@index` (passes the store), and `TeamController@index` (management flag) use `AdminStoreAccess`.
- `AuditLog` adds `actionLabel()` and `details()` for Persian activity descriptions; `User` adds the `auditLogs()` relation; `AuditLogger::record()` accepts a nullable store.
- FormRequests `UpdateStoreStatusRequest` / `UpdateStorePlanRequest` validate the enum values and authorize the admin role. `UpdateStoreSlugRequest` lowercases the input, validates the slug format, uniqueness (ignoring the current store), and reserved words via `ReservedStoreSlugs`, and authorizes the admin role.
- Routes live under `auth` + `role:admin`, prefixed `/admin`, named `admin.*`; `/stores/export` and `/stores/leave` are registered before `/stores/{store}`.

## Views

- `layouts/admin.blade.php`: Tailwind v4 shell with sidebar navigation (Dashboard, Visit main site directly below Dashboard, Admins & activity, My profile), top bar, flash messages, dark-mode variants, and the same conditional Vite include used by `welcome.blade.php`.
- `layouts/panel.blade.php`: adds a `panel-banner` section rendered above flash messages.
- `layouts/seller.blade.php`: resolves the opened store through `AdminStoreAccess`, shows the admin-in-store banner with the exit form, and uses the opened store for links and navigation.
- `admin/dashboard.blade.php`: summary cards (sales, subscription revenue, conversion percentage only, support follow-ups), sales bar chart (inline SVG with daily/monthly toggle, filters kept, full-column hover hit areas that show a tooltip and highlight the hovered bar), alerts report, filter form (name, plan, status, sales date range), paginated stores table with export button and action forms (details link, suspend modal, activate, plan select, delete modal or disabled delete with invoice tooltip), recent invoices table, and the shared confirmation modal.
- `admin/partials/confirm-modal.blade.php`: shared confirmation modal with a required reason textarea used by suspend and delete.
- New views: `admin/testimonials/index.blade.php`, `admin/support-tickets/index.blade.php`, `admin/support-tickets/show.blade.php`, `admin/audit-logs/index.blade.php`, `admin/plans/index.blade.php`, `admin/system/index.blade.php`, `auth/change-password.blade.php`; `support.blade.php` adds the public support form; `layouts/admin.blade.php` adds the new sidebar links.
- `admin/stores/show.blade.php`: store details page with summary cards, store and seller information, members table, products table, invoices table, site address editing form, and enter-panel/visit-site header actions.
- `admin/profile.blade.php`: admin information card and own activity table.
- `admin/admins/index.blade.php`: add-admin form and admins list with activity counts.
- `admin/admins/show.blade.php`: admin information card and activity table.
- `admin/partials/activity.blade.php`: shared activity table with pagination.
- Existing `admin/dashboard` heading text is preserved because the Phase 1 login test asserts it.

## TDD Order

1. RED tests for dashboard listing/counts, store status suspension and reactivation effects, plan upgrade, delete-with-invoices rejection, delete success, role refusals, guest redirect, and status validation.
2. Controllers, service, requests, routes, layout, and dashboard view.
3. RED tests for sales chart data, recent invoices, alerts, CSV export, admin store panel access (enter/leave/refusal/audit), admin profile/admins/activity, and store action audit logs.
4. Implement the new controller actions, `AdminStoreAccess`, `SalesDateRange`, `AdminUserService`, views, middleware/request updates.
5. Full suite and Pint.
