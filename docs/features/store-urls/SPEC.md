# Store URL Paths — SPEC

## Goal

Each store gets a public page on the main domain, using the store slug as the first URL segment (SRS URL-002, URL-003).

## Requirements

- URL-001: Every store has a unique `slug`.
- URL-002: The public store page uses `/{store_slug}`.
- URL-003: Inner store routes use `/{store_slug}/...`.
- URL-004: The slug is unique across the main domain.
- URL-005: Reserved words must not be used as a slug.
- URL-008: A suspended or inactive store must not be usable from the public path.

## Behavior

| Path | Route name | Purpose |
|---|---|---|
| `/{slug}` | `shop.show` | Public storefront |
| `/{slug}/cart` | `shop.cart.show`, `shop.cart.store` | Cart |
| `/{slug}/cart/{product}` | `shop.cart.destroy` | Remove from cart |
| `/{slug}/checkout` | `shop.checkout.create`, `shop.checkout.store` | Checkout |
| `/{slug}/orders` | `shop.orders.index` | Order history |

## Rules

- The shop route group is registered last. Fixed routes (`/about`, `/login`, `/features`, ...) match first.
- A slug that is a reserved word gets a numeric suffix when it is generated (`About` becomes `about-2`).
- The reserved list lives in `App\Support\ReservedStoreSlugs`.
- Unknown slugs return 404. Suspended stores return 404 through the `shop.public` middleware.

## Out of Scope

- User-entered slug editing and redirects from an old slug (URL-007).
- Custom domains (URL-009, phase 4).
