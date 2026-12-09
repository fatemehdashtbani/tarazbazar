# Public Storefront, Cart & Checkout — Spec

Source: `docs/SRS.md` (Customer storefront and checkout requirements, BR-003, BR-004).

## Public storefront

| Method | URI | Name |
| --- | --- | --- |
| GET | `/shop/{store:slug}` | `shop.show` |
| GET | `/shop/{store:slug}/cart` | `shop.cart.show` |
| POST | `/shop/{store:slug}/cart` | `shop.cart.store` |
| DELETE | `/shop/{store:slug}/cart/{product}` | `shop.cart.destroy` |
| GET | `/shop/{store:slug}/checkout` | `shop.checkout.create` |
| POST | `/shop/{store:slug}/checkout` | `shop.checkout.store` |

- Every storefront route is public (no authentication required) and resolves the store through its slug.
- A suspended store responds `404 Not Found`; it is not browsable or purchasable.
- The storefront lists only products with `is_published = true` belonging to that store.

## Product visibility

- New `products.is_published` boolean, default `true`.
- `PATCH /seller/products/{product}/visibility` updates it (seller group only, tenant-scoped 404 for foreign products).
- Draft products are hidden from the storefront and cannot be added to a cart (`404`).

## Cart

- Session based: `session('cart')` holds `{store_id, items: {product_id: quantity}}`.
- Adding a product from another store replaces the cart, so a cart always belongs to one store.
- Adding the same product again increases its quantity.
- Cart page shows the product titles, prices, quantities, line totals and the overall total.
- Removing a line drops it from the session.
- Cart totals are recomputed from current product prices and stock, never trusted from the session.

## Checkout

- Requires `name` (string, max 255) and `phone` (string, max 30).
- An empty cart is rejected with a validation error on `cart`.
- The order is written through the existing `InvoiceService`, so it produces a `sell` invoice with its items and decrements `products.stock` inside one transaction with row locks.
- The invoice keeps the buyer's `customer_name` and `customer_phone`.
- If a product no longer has enough stock, checkout fails with a `cart` validation error, no invoice is written, and no stock changes.
- On success the cart is cleared and the buyer returns to the storefront with a confirmation message.

## Out of scope

- Customer accounts, shipping addresses, payments, and order status tracking.
- Multi-store carts, quantity editing beyond add/remove, and coupons.
- Drafting products or scheduled publishing.
