# Products — Plan

## Schema

- The `products` table already exists from Phase 1: `store_id`, `title`, `price`, `stock`.
- `2026_12_11_000000_add_image_path_to_products_table` adds a nullable `image_path` string after `title`.
- `products.is_published` comes from the storefront phase.

## Application

- `StoreProductRequest` validates `title`, `price`, `stock`, and the optional `image`; `store_id` is absent from the rules.
- `ProductService::create()` owns the freemium invariant (BR-001). It counts the store's products and throws `ValidationException` on the `product` key when a free store already owns 50.
- `ProductService::update()` replaces the stored image and removes the old file.
- `ProductService::delete()` removes the image file before it deletes the product.
- `ProductService` keeps the upload on the `public` disk under `products/{store_id}` and writes only the path to `image_path`. `store_id` is never read from the request.
- `ProductController` resolves the current store from `auth()->user()->store`, never from request input, and passes the validated data, including the upload, to the service.
- `ProductController@index` applies the optional `q` and `status` filters and calls `withQueryString()` on the paginator.
- `InvoiceController@index` applies the optional `q` and `type` filters the same way.

## Routes and Views

- Resource routes under the `seller.` name and `/seller` prefix with `auth`, `role:seller`, `store.active`.
- Blade views `seller/products/index`, `create`, `edit`, `show`, plus a shared form partial.
- The form partial uses `enctype="multipart/form-data"` and shows a preview of the current image.
- `seller/products/index` shows a thumbnail, a search box, and a publication status filter.
- `seller/invoices/index` shows a search box, a type filter, and the buyer name column.
- The storefront and the cart use `Product::image_url` and fall back to the placeholder.

## Storage link

- The image URLs need the public disk link. The setup runs `php artisan storage:link` once, which connects `public/storage` to `storage/app/public`.

## TDD Order

1. Write RED feature tests for creation, validation, mass-assignment, index scoping, role/suspension refusal, tenant isolation (edit/update/delete), and freemium limits.
2. Add RED tests for image upload, replacement, deletion, invalid file types, and storefront rendering.
3. Add RED tests for the product and invoice search and filter behavior.
4. Implement request, service, controller, routes, and views.
5. Run the full suite and Pint.
