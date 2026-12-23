# Admin Two-Factor Authentication — Spec

## Setup

- Each admin can manage 2FA from `/admin/two-factor` (linked from the profile page).
- Enable: generates a base32 TOTP secret, shows the secret and `otpauth://` URI for an authenticator app.
- Confirm: a valid 6-digit TOTP code (SHA1, 30 seconds, one-step clock window) confirms the setup and issues 8 one-time recovery codes. Plain recovery codes are shown once; only bcrypt hashes are stored.
- Disable: requires the current account password.
- Secrets are stored encrypted (`two_factor_secret` encrypted cast) and hidden from arrays/JSON.
- Audit actions: `admin.two_factor.enabled`, `admin.two_factor.disabled`, `auth.two_factor_failed`, `auth.two_factor_passed`.

## Login flow

- After a correct admin email and password, if 2FA is enabled the session is not authenticated yet.
- The admin is redirected to `/two-factor-challenge` and must enter a 6-digit TOTP code or a recovery code.
- Valid code: login completes, `last_login_at` updates, session regenerates, redirect to the admin dashboard.
- Used recovery codes are removed from the stored hashes.
- The challenge accepts 5 failed attempts per user/IP per minute, then temporarily locks.
- Non-admin users are not affected.

## Login rate limiting

- Admin login attempts use a separate throttle key (`admin-login|email|ip`): 5 failed attempts lock the admin login for 15 minutes.
- A blocked admin attempt records `auth.login_blocked` with reason `rate_limited`.
- General user login keeps the existing 5 attempts / 60 seconds limit.

## Tests

- `tests/Feature/Admin/AdminTwoFactorTest.php`
- `tests/Feature/Auth/LoginTest.php`
