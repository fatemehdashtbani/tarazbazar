# Products — Plan

## Schema

The `products` table already exists from Phase 1: `store_id`, `title`, `price`, `stock`.

## Application

- `StoreProductRequest` validates `title`, `price`, and `stock`; `store_id` is absent from the rules.
- `ProductService::create()` owns the freemium invariant (BR-001). It counts the store's products and throws `ValidationException` on the `product` key when a free store already owns 50.
- `ProductController` resolves the current store from `auth()->user()->store`, never from request input.
- Tenant-scoped reads use `$store->products()->findOrFail($product->getKey())`, which yields `404` for another store's product.
- `Product::$fillable` excludes `store_id` so mass assignment cannot move a product between stores.

## Routes and Views

- Resource routes under the `seller.` name and `/seller` prefix with `auth`, `role:seller`, `store.active`.
- Blade views `seller/products/index`, `create`, `edit`, `show`, plus a shared form partial.

## TDD Order

1. Write RED feature tests for creation, validation, mass-assignment, index scoping, role/suspension refusal, tenant isolation (edit/update/delete), and freemium limits.
2. Implement request, service, controller, routes, and views.
3. Run the full suite and Pint.
