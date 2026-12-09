# Session Order History — Spec

Source: `docs/features/storefront/SPEC.md` (checkout) and `docs/SRS.md`.

## Endpoint

| Method | URI | Name |
| --- | --- | --- |
| GET | `/shop/{store:slug}/orders` | `shop.orders.index` |

- Public route, guarded by the same `shop.public` middleware: a suspended store returns `404`.
- Lists the invoices that the current session checked out at this store, newest first.

## Data

- On a successful checkout, `CheckoutController` appends the new invoice id to `session('orders')`.
- The history query is always scoped through `$store->invoices()->whereIn('id', $sessionOrderIds)`, so a session id belonging to another store is ignored.
- Each row shows the invoice number (`#id`), creation time, total amount, and status.
- Order status is rendered as “تکمیل شده” (completed). There is no fulfilment lifecycle yet; every session order originates from a successful checkout and is therefore complete.
- An empty history renders a Persian empty state instead of a table.

## Out of scope

- Order status transitions, cancellation, refunds, and tracking codes.
- Persisting the customer identity across sessions or devices.
- Pagination (the session list is naturally short).
