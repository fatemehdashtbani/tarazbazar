# Product Soft Deletes — Spec

Source: `docs/SRS.md` (accounting history must be preserved) and the product deletion bug: deleting a product that is referenced by `invoice_items` raised a `FOREIGN KEY constraint failed` `QueryException` because the foreign key is `restrictOnDelete`.

## Rule

- `products` are soft deleted. A deleted product keeps its row (`deleted_at` is filled) so invoice history stays valid.
- `invoice_items.product_id` continues to reference the same row; no accounting data is rewritten.
- The product image file is still removed on deletion, because the image is presentation-only and no longer needed.

## Behaviour

| Surface | Behaviour |
| --- | --- |
| Seller product list (`seller.products.index`) | Deleted products are excluded by the default Eloquent scope. |
| Seller product show/edit/visibility/delete | A deleted product resolves as `404`. |
| Public storefront (`/shop/{store:slug}`) | Deleted products are excluded; the product cannot be added to a cart. |
| Invoice creation | A deleted product cannot be invoiced (`firstOrFail`). |
| Seller invoice detail (`seller.invoices.show`) | Line items still show the deleted product's title, quantity, and amounts. |
| Freemium limit | Counts only live products, so a seller may replace deleted products. |
| Admin store deletion | Deletes the store row; the database cascade removes its product rows as before. |

## Out of scope

- Restoring deleted products from the UI, or a trash/index of deleted products.
- Force-deleting products, or a retention/purge policy.
- Soft deleting other models (stores, invoices, users).
