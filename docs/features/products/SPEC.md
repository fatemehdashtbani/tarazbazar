# Products — Spec

Source: `docs/SRS.md`, section “Product Management (Freemium Logic)” and business rules BR-001, BR-002, BR-004.

## Endpoints

All endpoints live under `/seller/products` and are protected by `auth`, `role:seller`, and `store.active`.

| Method | URI | Name |
| --- | --- | --- |
| GET | `/seller/products` | `seller.products.index` |
| GET | `/seller/products/create` | `seller.products.create` |
| POST | `/seller/products` | `seller.products.store` |
| GET | `/seller/products/{product}` | `seller.products.show` |
| GET | `/seller/products/{product}/edit` | `seller.products.edit` |
| PUT/PATCH | `/seller/products/{product}` | `seller.products.update` |
| DELETE | `/seller/products/{product}` | `seller.products.destroy` |
| PATCH | `/seller/products/{product}/visibility` | `seller.products.visibility.update` |

## Rules

- A seller creates, reads, updates, and deletes products only for `auth()->user()->store_id`.
- `store_id` is never accepted from the request body; the service attaches it from the authenticated seller's store.
- Reading or mutating another store's product returns `404 Not Found` so the existence of the record is not disclosed (BR-004).
- A `customer` and an unauthenticated guest cannot reach seller product routes. A suspended seller receives `403 Forbidden` (BR-002).
- `title` is required, at most 255 characters. `price` is required, numeric, at least 0, at most 9,999,999,999.99. `stock` is required, an integer, at least 0.
- A store on the `free` plan may own at most 50 products. The 51st creation is rejected with a `422` validation error on the `product` key: “You have reached the 50 product limit on the Free plan. Upgrade to Pro to add more products.” (BR-001)
- A store on the `pro` plan has no product limit.
- The limit check counts products of the seller's own store only.

## Product image

- `products.image_path` is a nullable string that holds the path of the image on the `public` disk.
- `image` is optional on both create and update. When present it must be an image of type `jpg`, `jpeg`, `png`, or `webp`, at most 2048 KB.
- The service stores the upload under `products/{store_id}/` on the `public` disk and keeps the generated path in `image_path`.
- Replacing the image deletes the previous file. Deleting the product deletes its image file.
- A product without an image keeps the “تصویر محصول” placeholder in the storefront.
- `Product::image_url` returns the public URL, or `null` when the product has no image.
- The storefront cards, the cart lines, the seller product list, the seller product page, and the product form all show the image when it exists.

## Search and filter

- `GET /seller/products` accepts two optional query parameters that stay scoped to the seller's store:
  - `q`: a partial, case-insensitive match on `title`.
  - `status`: `published` or `draft`; any other value is ignored.
- Both filters are combined with the store scope and keep the other parameter inside the pagination links.
- An empty result shows a Persian “محصولی با این جستجو پیدا نشد.” message.
- Invoices work the same way: `GET /seller/invoices` accepts `q` (invoice number or buyer name) and `type` (`buy` or `sell`).
