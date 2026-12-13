# Store URL Paths — PLAN

SRS: URL-001 to URL-006, URL-008.

## Steps

1. Add `App\Support\ReservedStoreSlugs` with the reserved list.
2. Change store slug generation to skip reserved words (`Store::generateUniqueSlug`).
3. Move the shop route group to the end of `routes/web.php` and drop the `shop/` prefix. Keep route names, so every `route('shop.*')` call still works.
4. Update tests that use a fixed `/shop/...` path.
5. Add tests for the root slug path, inner paths and a reserved store name.

## Result

- `route('shop.show', $store)` returns `/{slug}`.
- A store named `About` gets the slug `about-2`.
- Fixed pages keep their own routes.

## Checks

- `php artisan route:list --except-vendor`
- `php artisan test --compact tests/Feature/Storefront`
- `vendor/bin/pint --dirty --format agent`

## Follow-ups

- Slug edit and redirect (URL-007).
- Custom domain support (phase 4).
