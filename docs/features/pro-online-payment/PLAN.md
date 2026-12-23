# Online Pro Payment — Plan

1. Add status, gateway, authority and reference columns to `subscription_payments`; make `paid_at` nullable.
2. Add Zarinpal config and `.env.example` entries.
3. Add `ZarinpalGateway` and `PaymentGatewayException`.
4. Add `ProPaymentService` for starting and verifying payments, coupon use, Pro extension and audit rows.
5. Add `Seller\UpgradeController` plus seller routes and the upgrade view; add the seller sidebar link.
6. Remove the admin manual payment route, controller method and form; update payment export and revenue queries to use paid payments.
7. Update the public plans page call to action and FAQ text.
8. Add tests, update existing tests and add docs.
