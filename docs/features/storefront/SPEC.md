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

- Browsing the store, the cart, and order history are public (no authentication required) and resolve the store through its slug.
- Checkout requires an authenticated user: a guest is redirected to `/login` and returns to the checkout page after logging in.
- A suspended store responds `404 Not Found`; it is not browsable or purchasable.
- The storefront lists only products with `is_published = true` belonging to that store.

## Product search

- The storefront header has a search icon. A click opens a search box that posts `GET /shop/{store:slug}?q=...`.
- The box is already open on a page that has a `q` value, and it keeps that value.
- `q` is a partial, case-insensitive match on the product title. It applies only to published products of the current store.
- A search with no result shows “محصولی با این جستجو پیدا نشد.” and a link back to all products.
- The page title and heading show “نتایج جستجو برای «q»” while a search is active. Pagination links keep `q`.

## Product images

- A storefront card shows the product image from `Product::image_url` with the product title as `alt` text.
- A product without an image keeps the “تصویر محصول” placeholder.
- Cart lines show a small thumbnail next to the title when the product has an image.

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

- Shipping addresses, payments, and order status tracking.
- Customer account management beyond registration and login.
- Multi-store carts, quantity editing beyond add/remove, and coupons.
- Search by category, price range, or sorting options.
- Drafting products or scheduled publishing.
