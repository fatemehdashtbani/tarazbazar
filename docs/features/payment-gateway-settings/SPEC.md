# Payment Gateway Settings — Spec

- Admins with the `plans` permission can save the Zarinpal merchant ID and sandbox switch on `/admin/plans` (“تنظیمات درگاه پرداخت آنلاین”).
- Settings are stored in the `settings` table under `zarinpal_merchant_id` and `zarinpal_sandbox`.
- `App\Support\PaymentSettings` reads the saved setting first and falls back to `config('services.zarinpal.*')` / `.env` when no setting row exists.
- `ZarinpalGateway` uses `PaymentSettings` for the merchant ID and the sandbox/production base URL.
- When the merchant ID is empty, the seller sees an error that points to the admin plans page setting.
- Saving writes audit action `plan.payment_gateway.updated`.
- The plans page shows whether the gateway is configured.

## Tests

- `tests/Feature/Admin/PaymentGatewaySettingsTest.php`
- `tests/Feature/Admin/ProSubscriptionLifecycleTest.php` (gateway fallback via config)
