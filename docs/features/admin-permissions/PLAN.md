# Admin Permissions — Plan

1. Add `is_super_admin` and `admin_permissions` columns to `users` and mark existing admins as super admins.
2. Add the `AdminPermission` enum with Persian labels and descriptions.
3. Add `User::isSuperAdmin()`, `User::hasAdminPermission()` and `User::adminPermissionLabels()`.
4. Add `admin.permission` and `admin.super` middleware and register them in `bootstrap/app.php`.
5. Group admin routes by permission and protect `/admin/admins*` with `admin.super`.
6. Extend admin create/update requests and `AdminUserService` to save access level and permissions.
7. Update the admin create, edit, list and detail views; filter the admin sidebar and add access level labels.
8. Add feature tests and update docs.
