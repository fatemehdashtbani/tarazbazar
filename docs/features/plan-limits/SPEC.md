# محدودیت پلن‌ها برای همه بخش‌ها — SPEC

Source: `docs/SRS.md` sections 4.15 (SUB-001, SUB-003, SUB-006), BR-001, PRODUCT-009.

## Goal

The Free plan has a limit on every main section of the seller panel, not only products. The Pro plan is unlimited. All limits live in config and are enforced in the service layer, not in the UI.

## Limits

| Resource | Config key | Free | Pro | Error key |
| --- | --- | --- | --- | --- |
| Products | `plans.limits.free.products` | 50 | unlimited (`null`) | `product` |
| Invoices | `plans.limits.free.invoices` | 50 | unlimited (`null`) | `invoice` |
| Categories | `plans.limits.free.categories` | 10 | unlimited (`null`) | `category` |
| Customers | `plans.limits.free.customers` | 100 | unlimited (`null`) | `customer` |
| Team members | `plans.limits.free.members` | 0 (Pro only) | unlimited (`null`) | `member` |

- `null` means unlimited. `0` means the action is not allowed on the plan.
- Products, invoices and team members are enforced now. Categories and customers are not built yet; their limits are ready in `config/plans.php` for when those sections are added.
- Downgrading a store to Free keeps all existing data. It only blocks new records above the limit (SUB-006).

## Rules

- `App\Services\PlanLimitService` reads the limit from `config/plans.php` for the store plan and throws a `ValidationException` with the Persian message from `App\Enums\PlanResource::limitReachedMessage()`.
- The limit counts only the records of the seller's own store.
- Product and invoice creation lock the store row inside a database transaction, so concurrent requests cannot go past the limit (BR-001, PRODUCT-009).
- Adding a team member on the Free plan is refused. The owner who registered the store stays as the only member.
- A customer checkout creates a sell invoice, so it also counts toward the invoice limit of the store.
- The plans page and the home FAQ show the new limits.
