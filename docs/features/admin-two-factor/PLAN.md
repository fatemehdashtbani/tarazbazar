# Admin Two-Factor Authentication — Plan

1. Add `two_factor_secret`, `two_factor_recovery_codes` and `two_factor_confirmed_at` to `users`; cast/encrypt/hide them on `User` and add helper checks.
2. Add `TwoFactorService` for secret generation, otpauth URI, TOTP verification, recovery code hashing/verification.
3. Add `Admin\TwoFactorController` (show/enable/confirm/disable) and routes/views, linked from the admin profile.
4. Add `Auth\TwoFactorChallengeController` and guest routes for the challenge step; update `LoginRequest` and `AuthenticatedSessionController`.
5. Add admin-specific login throttling (5 attempts / 15 minutes) and audit logging.
6. Add audit labels and filter groups, tests and docs.
