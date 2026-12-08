# Accounting — Invoices & Stock — Plan

## Schema

- Existing `invoices`: `store_id`, `type`, `total_amount`. No change required.
- New `invoice_items`: `invoice_id` (cascade), `product_id` (restrict), `quantity`, `unit_price`, `line_total`, timestamps.

## Application

- `Invoice` gains `items()`. New `InvoiceItem` model with `invoice()` and `product()` relations and decimal casts.
- `StoreInvoiceRequest` validates `type` and `items.*`; deliberately no `store_id` rule.
- `InvoiceService::create(Store, InvoiceType, array $items)`:
  1. Opens `DB::transaction()`.
  2. Resolves each product through `$store->products()->lockForUpdate()`, so cross-tenant ids raise a 404.
  3. Enforces BR-003 for `sell` invoices with a `ValidationException` on the line.
  4. Creates the invoice and its items, then increments or decrements `products.stock`.
  5. Returns the invoice.
- `InvoiceController` (seller namespace) resolves the store from the authenticated user via a shared concern and scopes index/show.
- Routes added to the existing seller group; basic Blade views for index/create/show.

## TDD Order

1. RED feature tests: buy/sell stock effects, multi-line totals, oversell 422, rollback atomicity, cross-store product 404, index/show isolation, role and suspension refusals.
2. Migrations, models, request, service, controller, routes, views.
3. Full suite and Pint.
4. Remove the legacy source and add `legacy_code/` to `.gitignore`.
