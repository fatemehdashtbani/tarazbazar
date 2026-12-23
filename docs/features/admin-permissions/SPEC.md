# Admin Permissions — Spec

## Access levels

- Every admin has either full access (super admin, `is_super_admin = true`) or limited access with a list of selected permissions (`admin_permissions` JSON on `users`).
- Existing admins are migrated as super admins.
- Only a super admin can open `/admin/admins*`, create admins, edit them, reset passwords or delete them. Limited admins get `403 Forbidden`.
- Limited admins need at least one permission. They cannot change their own access level to limited.
- The last super admin cannot be deleted.

## Permission sections

- `stores`: store details, status, plan, slug, member actions, delete, export.
- `plans`: plan limits and price, trial, coupons, payment export.
- `support`: support tickets list, show, update, attachments, export.
- `testimonials`: testimonial approval and rejection.
- `reports`: financial report and its CSV export.
- `notifications`: notifications page.
- `audit_logs`: event report.
- `system`: system health, cache clear and backup.

## Behavior

- The dashboard stays readable for every admin; store action controls and the store export button are hidden without `stores`.
- Sidebar items are hidden when the admin lacks the matching permission.
- Unauthorized admin requests return `403` and are recorded as `access.denied`.
- The admin create and edit forms let a super admin choose full or limited access and tick the allowed sections.
- Admin list, details and edit pages show the access level and the selected sections.
- Admin create/update audit rows store the access level and permission list; the event report shows `access_level` changes.

## Tests

- `tests/Feature/Admin/AdminPermissionsTest.php`.
