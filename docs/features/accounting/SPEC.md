# Accounting — Invoices & Stock — Spec

Source: `docs/SRS.md` (Accounting Module, BR-003, BR-004) and the legacy Hesabdari logic (purchase/sales invoices and stock movements) that was analysed before removal.

## Legacy behaviour carried over

- A purchase invoice increases stock and a sales invoice decreases it.
- Stock may not go negative: a sale is rejected when the requested quantity exceeds the available stock.
- Invoice lines store quantity, unit price, and line total; the invoice stores the sum of line totals.
- Stock updates and invoice writes happen atomically inside a database transaction with the product locked for update.

## New endpoints

All endpoints live under `/seller/invoices` and are protected by `auth`, `role:seller`, and `store.active`.

| Method | URI | Name |
| --- | --- | --- |
| GET | `/seller/invoices` | `seller.invoices.index` |
| GET | `/seller/invoices/create` | `seller.invoices.create` |
| POST | `/seller/invoices` | `seller.invoices.store` |
| GET | `/seller/invoices/{invoice}` | `seller.invoices.show` |

## Rules

- `type` is required and must be `buy` or `sell`.
- `items` is required, an array with at least one entry. Each entry needs `product_id` (integer, distinct, existing), `quantity` (integer ≥ 1), and `unit_price` (numeric ≥ 0).
- The invoice is stored under `auth()->user()->store_id`; `store_id` is never read from the request.
- Every `product_id` must belong to the authenticated seller's store. A product of another store resolves to `404 Not Found` (BR-004) and the invoice is not written.
- A `sell` invoice is rejected with `422 Unprocessable Content` when a line quantity exceeds the product's current stock (BR-003). The error is attached to `items.{index}.quantity`, e.g. `Insufficient stock for "Rug". Available: 5.`
- The stock check, invoice creation, line creation, and stock update run in one `DB::transaction()`. One failing line rolls back the whole invoice.
- A `buy` invoice increases stock and has no upper bound.
- Invoice creation is refused to customers, suspended sellers, and guests.

## Out of scope (later phases)

- Editing/cancelling invoices and reversing stock.
- Suppliers/customers, payments, expenses, and Jalali invoice numbering from the legacy system.
- Stock movement history; stock is the authoritative counter on `products.stock` in this architecture.
