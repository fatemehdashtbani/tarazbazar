# Online Pro Payment — Spec

## Seller flow

- Sellers open `/seller/upgrade` from the sidebar item “ارتقای اشتراک”.
- The page shows the store plan, the annual Pro price in toman and the current expiry date.
- The seller can enter an optional active coupon code and submit “پرداخت آنلاین و فعال‌سازی Pro”.
- The app creates a `pending` `subscription_payments` row (amount, discount, coupon, status, gateway) and asks Zarinpal for a payment authority.
- On gateway success, the seller is redirected to the Zarinpal StartPay URL.
- If the gateway is not configured or the request fails, the payment row becomes `failed` and the seller sees a validation error. A message explains that the merchant ID must be set.

## Callback and verification

- Zarinpal returns to `/seller/upgrade/callback` with `Authority` and `Status`.
- The payment is found by authority and must belong to the current seller store. Otherwise the app returns `404` or `403`.
- `Status != OK` or a mismatched authority marks the payment `failed`.
- Successful verification (`code` 100 or 101):
  - marks the payment `paid`, stores `paid_at` and `reference_id`;
  - increments the coupon `used_count`;
  - sets the store to Pro for one year, extending from the current expiry when it is still in the future;
  - clears `pro_expiry_warned_at`;
  - records `subscription.payment.paid`.
- Repeated callbacks for a paid payment are idempotent.
- Failed verification records `subscription.payment.failed`.
- `amount` is stored in toman; the gateway receives rial (`amount * 10`).

## Admin panel

- Manual payment recording is removed: the admin form and `admin.plans.payments.store` route are gone.
- The plans page lists recent payments with status and shows a note that payment is online.
- The payment CSV export includes status, gateway and gateway reference columns.
- Subscription revenue cards and reports count only payments with `status = paid`.

## Configuration

- Admins with the `plans` permission save the merchant ID and sandbox switch on `/admin/plans` (“تنظیمات درگاه پرداخت آنلاین”). These settings are stored in `settings` and take priority.
- Fallback: `config/services.php` → `zarinpal.merchant_id` (`ZARINPAL_MERCHANT_ID`) and `zarinpal.sandbox` (`ZARINPAL_SANDBOX`).
- `ZarinpalGateway` uses the Zarinpal REST v4 request and verify endpoints via Laravel HTTP client.

## Tests

- `tests/Feature/Admin/ProSubscriptionLifecycleTest.php` (with `Http::fake`).
