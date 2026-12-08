# Authentication & Authorization — Spec

## Roles

| Role | Dashboard |
| --- | --- |
| `admin` | `/admin/dashboard` |
| `seller` | `/seller/dashboard` |
| `customer` | `/storefront` |

## Requirements

- A user has exactly one role: `admin`, `seller`, or `customer`.
- Sellers belong to a store through `users.store_id`; admins and customers do not require a store.
- A user logs in through `POST /login` with `email` and `password` using the standard Laravel session guard.
- `admin` users can access the admin dashboard and are refused the seller dashboard and storefront.
- `seller` users can access the seller dashboard and are refused the admin dashboard and storefront.
- `customer` users can access the storefront and are refused the admin and seller dashboards.
- A seller whose store has `status = suspended` cannot log in. The login request returns `403 Forbidden` and the session stays unauthenticated.
- An already authenticated seller whose store is suspended is refused access to seller routes with `403 Forbidden`.
- Unauthenticated requests to protected routes redirect to `/login`.
- A successful login redirects to the role's dashboard; a logout invalidates the session.

## Out of Scope (this phase)

- Registration, password reset, and email verification.
- Product and invoice CRUD; only the schema and models exist in this phase.
