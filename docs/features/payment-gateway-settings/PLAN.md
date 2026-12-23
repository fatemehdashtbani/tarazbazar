# Payment Gateway Settings — Plan

1. Add `PaymentSettings` with `merchantId()`, `sandbox()` and `update()`.
2. Inject `PaymentSettings` into `ZarinpalGateway` and update the not-configured message.
3. Add `PlanController@updatePaymentGateway`, route `admin.plans.payment-gateway.update` inside the plans permission group, and the form on the plans page.
4. Record an audit row and add the action label/filter group.
5. Add tests for saving settings, seller redirect, permission denial and blank merchant error.
