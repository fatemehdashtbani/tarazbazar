# Public Storefront, Cart & Checkout — Plan

## Schema

- `stores.slug` (nullable, unique) with a backfill for existing rows and automatic generation in the `Store` model.
- `products.is_published` boolean, default `true`.
- `invoices.customer_name` and `invoices.customer_phone` (nullable strings) to keep buyer details on the sale.

## Application

- `Store::booted()` assigns a unique slug from the name when none is provided.
- `Product` gains `is_published` in its fillable attributes and casts.
- `Cart` support class wraps the session array with `add`, `remove`, `items`, `total`, `count`, and `clear`.
- `InvoiceService::create()` accepts optional extra invoice attributes so checkout can attach the buyer details without breaking Phase 3 callers.
- `StorefrontController@show` lists published products of an active store.
- `CartController` handles show/store/destroy.
- `CheckoutController` validates the buyer, delegates to `InvoiceService`, maps stock failures to a `cart` error, clears the cart, and redirects back to the shop.
- `EnsureStoreIsPublic` middleware (`shop.public`) returns 404 for suspended stores on every shop route.
- Seller `ProductController` gains `updateVisibility`, scoped through the current store.

## Views

- `layouts/shop.blade.php`: Tailwind v4 storefront shell with header, cart link with item count, flash messages, and the conditional Vite include.
- `shop/show.blade.php`: responsive product grid with price, stock state, and an add-to-cart form per card.
- `shop/cart.blade.php`: line items, totals, remove actions, and a checkout call to action.
- `shop/checkout.blade.php`: buyer name/phone form and order summary.
- Seller product index gains a visibility badge and a Publish/Unpublish form.

## TDD Order

1. RED tests for storefront visibility, suspended/unknown store 404s, seller visibility toggling and tenant/role guards, cart sessions, cart page rendering and removal, successful checkout with stock decrement and invoice customer fields, stock failures, empty cart, and validation.
2. Migrations, models, middleware, services, controllers, routes, views.
3. Full suite and Pint.
