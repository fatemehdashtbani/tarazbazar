# Platform Admin — Dashboard & Store Management — Spec

Source: `docs/SRS.md` section “Platform Admin (مدیر کل سایت)”.

## Access

- `/admin/*` endpoints require `auth` and `role:admin`.
- A seller or customer receives `403 Forbidden`; a guest is redirected to `/login`.
- Only admins can suspend/activate stores, change plans or site addresses, delete stores, add admins, or open a store seller panel.

## Dashboard

- Lists every registered store with: id, name, plan, status, products count, invoices count, and store sales (sum of `sell` invoices).
- Shows platform summary cards: total stores, active stores, pro stores, total site sales ("فروش کل سایت ها"), platform subscription revenue (sum of recorded Pro upgrade payments), Pro store conversion (shows only the percentage, e.g. "۳۳٪", under "فروشگاه‌های ویژه / نرخ تبدیل"), and support follow-ups (Pro stores expiring within 14 days and free stores near the 50 product/invoice cap).
- Filters: search by store name (`q`), plan (`plan`), status (`status`), and sales date range (`range`: `today`, `week` starting Saturday, `month`, `year`); invalid filter values are ignored. Store counts and membership cards always show platform totals, not filtered totals. The date range applies to the total site sales card and each store's sales column; it does not remove stores from the list.
- Sales chart below the summary cards: a bar chart of platform-wide `sell` invoice totals with Solar Hijri labels. Hovering anywhere over a bar column shows a tooltip with that date and amount and highlights that bar. `chart=daily` (default) shows the last 14 days; `chart=monthly` shows the last 12 months. Invalid values use `daily`. Chart totals are not changed by the store filters or the sales date range.
- Recent invoices table: the latest 10 invoices from all stores (number, store link, type, customer, amount, date).
- Alerts report ("گزارش خطا و هشدار") lists: suspended stores, stores without products, and free-plan stores that used at least 80% of the products or invoices limit. Pro stores are never near-limit.
- Store export: "خروجی Excel (CSV)" downloads a UTF-8 CSV (with BOM so Excel shows Persian correctly) of all stores matching the active `q`, `plan`, `status`, and `range` filters. Columns: id, name, site URL, plan, status, products count, invoices count, sales total (Toman), created date. The file name is `stores-YYYY-MM-DD.csv`.
- Paginates the store list at 10 stores per page, keeping the active filters in the page links.
- Actions per row: Store details ("جزئیات فروشگاه"), Suspend/Activate, Change Plan, and Delete. "ورود به پنل این فروشگاه" and "مشاهده سایت" are only shown on the store details page.
- Suspending a store opens a confirmation modal that requires a reason; deleting a store also opens a confirmation modal with a required reason. The reason is stored in `audit_logs` meta and shown in the event report.
- The Delete button is disabled when the store has invoices, with the tooltip "به دلیل وجود فاکتور مالی، امکان حذف وجود ندارد".
- Sidebar links: Dashboard, Visit main site ("مشاهده سایت اصلی", directly below Dashboard), Admins & activity ("مدیران و فعالیت‌ها"), Testimonials ("نظرات مشتریان"), Support tickets ("تیکت‌های پشتیبانی"), Event report ("گزارش رویدادها"), Plan management ("مدیریت پلن‌ها"), My profile ("پروفایل من"), and System health ("سلامت سیستم").

## Store details page

- `/admin/stores/{store}` (`admin.stores.show`) requires `auth` and `role:admin`; sellers, customers, and guests are refused like the other admin endpoints.
- Shows store information (name, id, slug, plan, status, subscription expiry, created date), owner/seller details (name, phone, email, last login, count of joined stores), store members with role, last login, joined store count, account status, products, and invoices.
- Members table actions: suspend/reactivate the member account and force a password change on next login. Suspended users cannot log in or use panel routes; forced users are redirected to `/account/password` until they set a new password.
- Seller changes section lists the store's audit rows performed by seller accounts (time, seller, action, details).
- Shows financial figures: total sales (sum of `sell` invoices), total purchases (sum of `buy` invoices), and profit/loss (sales minus purchases), in Toman.
- The site address (slug) is editable from the store information card (`admin.stores.slug.update`). Input is trimmed and lowercased; it must be 1–60 characters of lowercase Latin letters, digits, and inner hyphens, must be unique among stores, and must not be a reserved route word. Success returns to the store details page with a flash message; invalid input returns a validation error on `slug`.
- Header actions: "ورود به پنل این فروشگاه" (active stores only) and "مشاهده سایت" (active stores only). Suspended stores show a disabled enter button.

## Admin in a store seller panel (troubleshooting)

- `POST /admin/stores/{store}/enter` (`admin.stores.enter`) starts a session-scoped store panel access for the admin and redirects to `seller.dashboard`.
- The session stores the admin id and store id (`admin_store_access`). The access is valid only for that admin account and while the admin role is active.
- Suspended stores cannot be opened: the admin returns to the store details page with an error, and no access is stored.
- While the access is active, the admin passes the seller role/active-store/permission checks and sees the selected store's seller panel with full owner permissions. Each seller request resolves the opened store instead of `auth()->user()->store`.
- The seller panel shows a banner "شما به عنوان مدیر پلتفرم در پنل فروشگاه «…» هستید." with a "خروج از پنل فروشگاه" button (`POST /admin/stores/leave`, `admin.stores.leave`). Leaving clears the session access and returns to the store details page.
- Without an active access, an admin opening `/seller/*` still gets `403 Forbidden`.
- Entering and leaving are written to `audit_logs` (`store.entered`, `store.left`).

## Admin profile, admins, and activity log

- `/admin/profile` (`admin.profile.show`) shows the logged-in admin's information (name, email, phone, role, id, last login, created date) and their recent activity, paginated at 15 rows. `PUT /admin/profile` (`admin.profile.update`) edits name, phone, email, and optionally the password (requires current password) and logs `admin.profile.updated`.
- `/admin/admins` (`admin.admins.index`) lists all admin accounts with email, phone, activity count, last activity time, and a link to each admin's activity page. It shows a form to add a new admin.
- `POST /admin/admins` (`admin.admins.store`) creates a new `admin` account with full admin access. Fields: name, phone (11 digits starting with `09`, normalized from Persian digits), email (lowercase, unique), password (confirmed, Password defaults). Success returns to the admins list with a flash message; invalid input returns validation errors.
- `/admin/admins/{admin}` (`admin.admins.show`) shows one admin's information and their activity history, paginated at 15 rows. A non-admin user id returns `404`.
- Admins list search: `GET /admin/admins?q=...` filters by name, email, or phone.
- `/admin/admins/{admin}/edit` (`admin.admins.edit`) shows the edit form, the password reset form, and the delete action. `PUT /admin/admins/{admin}` (`admin.admins.update`) updates name, phone (normalized), and email (lowercase, unique ignoring the edited admin) and logs `admin.updated` with the changed fields. `PUT /admin/admins/{admin}/password` (`admin.admins.password.update`) sets a new confirmed password (Password defaults) and logs `admin.password_reset`. `DELETE /admin/admins/{admin}` (`admin.admins.destroy`) deletes another admin account and logs `admin.deleted`; deleting yourself or the last admin returns a validation error on `admin`. A non-admin id returns `404`. No password is written to the audit log.
- Admin store actions are recorded in `audit_logs` with the admin as actor and Persian action labels/details: status change (`store.status.updated`), plan change (`store.plan.updated`), slug change (`store.slug.updated`), store deletion (`store.deleted`, kept with `store_id` null and the store name in meta), entering/leaving a store panel (`store.entered`, `store.left`), and creating an admin (`admin.created`).
- Activity pages show time, action label, store name (or stored name for deleted stores), and a short Persian detail description.

## Moderation, support, event report, plans, and system health

- `/admin/testimonials` (`admin.testimonials.index`) is the testimonial moderation queue with status filters (`pending`, `approved`, `rejected`) and a search term `q` (author name, author title, body). `PATCH /admin/testimonials/{testimonial}/approve` publishes a testimonial; `PATCH .../reject` hides it (`rejected_at`). Both log `testimonial.approved` / `testimonial.rejected`. Only approved testimonials appear on public pages.
- Public `/support` shows a message form (`POST /support`, `support.store`) that stores a ticket with status `open`. Phone and email are required fields. Each ticket gets a unique public tracking code shown after submit. `/support/track` (`support.track`) shows a ticket's status, message, and admin reply when the sender enters the tracking code. `/admin/support-tickets` lists tickets with status filters and a search term `q` (name, email, phone, subject, message, tracking code) and shows sender, subject, and message; `GET /admin/support-tickets/export` downloads the filtered tickets as a UTF-8 CSV (`support-tickets-YYYY-MM-DD.csv`) and is registered before `/support-tickets/{ticket}`; `/admin/support-tickets/{ticket}` updates the status (`open`, `in_review`, `closed`), stores the admin reply (`replied_at`, `replied_by`), and displays the tracking code, logging `support.ticket.updated`.
- `/admin/audit-logs` (`admin.audit-logs.index`) is the event report with type filters (store, access, plan/payment, members, content, system) and a search term `q` (actor name or email, store name, action key). It shows time, actor (name, email, role), action, store, and Persian details, including who suspended a store or changed a plan and the entered reason. Failed logins (`auth.login_failed`), blocked logins (`auth.login_blocked`), and unauthorized access (`access.denied`) are recorded and shown here.
- `/admin/plans` (`admin.plans.index`) edits plan limits and the annual Pro price (stored in `settings`; empty limit means unlimited), activates a manual 14-day Pro trial for a store, records a Pro subscription payment (which sets the store to Pro and extends expiry by one year; sum feeds the dashboard subscription revenue card), and creates/toggles discount coupons (code, percent, max uses, expiry). All actions log audit rows. The payment form accepts an optional coupon code: a usable coupon discounts the entered amount by its percent, the payment stores the discounted amount and the discount amount, and the coupon `used_count` is incremented. An unknown, inactive, expired, or fully used coupon returns a validation error on `coupon_code`. `GET /admin/plans/payments/export` (`admin.plans.payments.export`) downloads all subscription payments as a UTF-8 CSV (`subscription-payments-YYYY-MM-DD.csv`) with id, store, amount, discount, coupon code, paid date, note, and recorder.
- `/admin/reports` (`admin.reports.index`) is the financial report: total store sales, total subscription revenue, monthly sales for the last 12 months with Solar Hijri labels, monthly subscription revenue for the last 12 months, and the plan share for each plan (store count, percentage of stores, all-time store sales, and a share bar). It also links to the payments and tickets CSV exports.
- `/admin/notifications` (`admin.notifications.index`) lists open tickets (`open` and `in_review`, oldest first); tickets without a reply that are older than 3 days are marked "طولانی‌شده". It also lists Pro stores whose subscription expires within 30 days or has already expired, with the remaining days or an expired badge. Sidebar links add "اعلان‌ها" and "گزارش مالی".
- `/admin/system` (`admin.system.index`) shows the app version (`config('app.version')`, default `2.1.0`), database connection status and driver (PostgreSQL label when `pgsql`), product image storage size/count under `storage/app/public`, quick actions to run `optimize:clear` and create a backup archive in `storage/app/backups` (database dump + `storage/app/public`), and the latest backup files. Cache clear and backup are logged.

## Rules

- `status` accepts `active` or `suspended`; `plan` accepts `free` or `pro` (validated through the existing enums).
- Suspending a store takes effect immediately: its seller can no longer log in (403) or use seller routes (403, BR-002). Activating restores access.
- A store may be deleted only when it has no invoices and a reason is given. Invoice refusal returns `422` with the existing Persian message; a missing reason returns a validation error on `reason`. (BR-004 / accounting history).
- Suspending a store requires a non-empty `reason` (max 500 characters). Activating does not require a reason.
- A suspended member account cannot log in or use panel routes; the member management actions are available only to admins from the store details page.
- Deleting a store without invoices cascades its products; its users become store-less (`store_id` null on delete).
- An admin cannot join a store as a member account; the store panel access is session-based and does not change roles or memberships.
- No password, token, or secret is written to the activity log.

## Out of scope

- Deleting stores with invoices via a force-delete/archive flow.
- Automatic online payment gateway for the Pro subscription (payments are recorded manually by the admin).
- Editing or removing admin accounts, or admin password reset from another admin account.
- Applying coupons automatically at an online checkout; coupons are defined and managed in the admin panel.
