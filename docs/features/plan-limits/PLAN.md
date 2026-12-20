# Plan Limits For All Sections — PLAN

## Steps

1. Add `limits` to `config/plans.php` for the `free` and `pro` plans.
2. Add `App\Enums\PlanResource` with the resource keys, error keys and Persian messages.
3. Add `App\Services\PlanLimitService` with `limit()`, `hasReachedLimit()` and `ensureCanCreate()`.
4. Use the service in `ProductService::create()` inside a transaction with a store lock.
5. Use the service in `InvoiceService::create()` inside the existing transaction with a store lock.
6. Use the service in `StoreMembershipService::add()` so adding members needs the Pro plan.
7. Show the Pro-only note on the team page for Free stores.
8. Update the plans page table, FAQ and meta description, and the home FAQ text.
9. Update `tests/Feature/Team/StoreMembershipTest.php` to use a Pro store when adding a member.
10. Add `tests/Feature/PlanLimitsTest.php` for invoice and member limits.

## Checks

- `php artisan test --compact tests/Feature/PlanLimitsTest.php tests/Feature/Team tests/Feature/Products tests/Feature/Invoices tests/Feature/Pages/PlansPageTest.php tests/Feature/Storefront`
- `vendor/bin/pint --dirty --format agent`

## Follow-ups

- Build the categories section and enforce `PlanResource::Categories` (10 on Free).
- Build the customers section and enforce `PlanResource::Customers` (100 on Free).
- Show remaining quota in the seller panel.
