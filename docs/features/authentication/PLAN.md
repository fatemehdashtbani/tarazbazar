# Authentication & Authorization — Plan

## Schema

- `stores`: `id`, `name`, `plan` (`free`/`pro`, default `free`), `status` (`active`/`suspended`, default `active`), timestamps.
- `users`: existing columns plus `role` (`admin`/`seller`/`customer`, default `customer`) and nullable `store_id` foreign key with `nullOnDelete`.
- `products`: `id`, `store_id` foreign key, `title`, `price` decimal, `stock` unsigned integer, timestamps.
- `invoices`: `id`, `store_id` foreign key, `type` (`buy`/`sell`), `total_amount` decimal, timestamps.
- `password_reset_tokens`: created with the users table in the first migration; used by the default `users` broker in `config/auth.php`.

## Application

- Backed enums: `StorePlan`, `StoreStatus`, `UserRole` in `app/Enums`.
- Eloquent models `Store`, `Product`, `Invoice`; `User` gains `role` cast and `store` relationship.
- Factories with role/store states for tests.
- `LoginRequest` validates credentials and authenticates with `Auth::attempt`; suspended sellers are refused before the session is regenerated.
- `EnsureUserHasRole` middleware (alias `role`) authorizes by role.
- `EnsureStoreIsActive` middleware (alias `store.active`) refuses suspended seller stores.
- `AuthenticatedSessionController` for create/store/destroy.
- Blade views: `auth/login`, `admin/dashboard`, `seller/dashboard`, `storefront/index`.

## Password reset

- `PasswordResetLinkController` shows `auth/forgot-password` and sends the broker link. It maps a failed broker status to a validation error on `email`.
- `NewPasswordController` shows `auth/reset-password` and resets the password with `Password::reset()`, then fires `PasswordReset`.
- `App\Notifications\ResetPasswordNotification` extends the Laravel reset notification and replaces the mail body with Persian text.
- `User::sendPasswordResetNotification()` sends that notification.
- `lang/fa/passwords.php` holds the Persian broker messages.
- Views `auth/forgot-password` and `auth/reset-password` extend `layouts/auth`; the login page links to `password.request`.

## TDD Order

1. Schema, enums, models, factories.
2. Feature tests for login, role dashboards, suspended seller, and guest redirect (RED).
3. Controllers, requests, middleware, routes, views (GREEN).
4. RED tests for the forgot-password page, notification, unknown email, valid token reset and login with the new password, invalid token, unconfirmed password, and the guest-only guard.
5. `php artisan test --compact` and `vendor/bin/pint --dirty`.
