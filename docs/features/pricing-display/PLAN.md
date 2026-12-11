# Price Display Without Decimals — Plan

## Views changed

- `seller/products/index.blade.php`, `seller/products/show.blade.php`
- `seller/invoices/index.blade.php`, `seller/invoices/show.blade.php`
- `admin/dashboard.blade.php`
- `shop/show.blade.php`, `shop/cart.blade.php`, `shop/checkout.blade.php`, `shop/orders.blade.php`

## Rule

- Use `number_format((float) $value)` for every price.
- Do not change the schema, the casts (`decimal:2`), the services, or the invoice totals.
- Only the HTML output is rounded.

## Tests

- `tests/Feature/Storefront/CartTest.php` expects `2,751` for a `2,750.50` line.
- `tests/Feature/Storefront/CheckoutTest.php` and `OrderHistoryTest.php` expect `2,400`.
- `tests/Feature/Storefront/StorefrontTest.php` expects `1,200`.
- `tests/Feature/Invoices/InvoiceTenantIsolationTest.php` expects `111`, `222`, and `123 تومان`.

## Verification

1. `php artisan test --compact`.
2. `php artisan view:cache` to catch Blade syntax errors.
3. `npm run build` when a style changed.
