# Price Display Without Decimals — Spec

## Requirement

Every price that the user sees is shown as a whole number in tomans, with a thousands separator and Latin digits. No view shows a decimal part.

Examples:

| Stored value | Shown value |
| --- | --- |
| `18500000.00` | `18,500,000` |
| `1200.00` | `1,200` |
| `2750.50` | `2,751` |

## Where it applies

- Seller panel: product list, product page, invoice list, invoice page (total, unit price, line total).
- Admin panel: total revenue on the dashboard.
- Storefront: product cards, cart lines, cart total.
- Checkout summary and order history.

## Rules

- Views format prices with `number_format((float) $value)` and never pass a second decimal argument.
- Rounding is the default of `number_format`: a half tuman rounds up (`2,750.50` becomes `2,751`).
- Stored amounts do not change. `products.price` and `invoices.total_amount` stay `decimal(12, 2)`; only the display is rounded.
- Because the display rounds, a sum of shown line prices can differ from a shown total by one tuman. The calculation always uses the stored values.
- Prices are always followed by the word “تومان” where the page has enough space.
