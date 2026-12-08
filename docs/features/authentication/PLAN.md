# Authentication & Authorization — Plan

## Schema

- `stores`: `id`, `name`, `plan` (`free`/`pro`, default `free`), `status` (`active`/`suspended`, default `active`), timestamps.
- `users`: existing columns plus `role` (`admin`/`seller`/`customer`, default `customer`) and nullable `store_id` foreign key with `nullOnDelete`.
- `products`: `id`, `store_id` foreign key, `title`, `price` decimal, `stock` unsigned integer, timestamps.
- `invoices`: `id`, `store_id` foreign key, `type` (`buy`/`sell`), `total_amount` decimal, timestamps.

## Application

- Backed enums: `StorePlan`, `StoreStatus`, `UserRole` in `app/Enums`.
- Eloquent models `Store`, `Product`, `Invoice`; `User` gains `role` cast and `store` relationship.
- Factories with role/store states for tests.
- `LoginRequest` validates credentials and authenticates with `Auth::attempt`; suspended sellers are refused before the session is regenerated.
- `EnsureUserHasRole` middleware (alias `role`) authorizes by role.
- `EnsureStoreIsActive` middleware (alias `store.active`) refuses suspended seller stores.
- `AuthenticatedSessionController` for create/store/destroy.
- Blade views: `auth/login`, `admin/dashboard`, `seller/dashboard`, `storefront/index`.

## TDD Order

1. Schema, enums, models, factories.
2. Feature tests for login, role dashboards, suspended seller, and guest redirect (RED).
3. Controllers, requests, middleware, routes, views (GREEN).
4. `php artisan test --compact` and `vendor/bin/pint --dirty`.
