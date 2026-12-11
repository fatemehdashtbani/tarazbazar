# Product Soft Deletes — Plan

1. RED tests: soft delete via the seller route, hidden from the seller list, hidden from the storefront, invoice detail still renders after deletion, and deleting an invoiced product no longer throws.
2. Migration: add a nullable `deleted_at` timestamp (indexed) to `products`.
3. `Product` model: add the `SoftDeletes` trait.
4. `InvoiceItem::product()`: add `withTrashed()` so invoice history resolves deleted products.
5. `ProductService::delete()`: keep deleting the image, then soft delete the model.
6. Update the two existing assertions that expected a hard delete (`assertModelMissing` / `assertDatabaseCount`) to `assertSoftDeleted`.
7. Full suite, Pint, and commit.
