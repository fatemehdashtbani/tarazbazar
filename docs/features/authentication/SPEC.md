# Authentication & Authorization — Spec

## Roles

| Role | Dashboard |
| --- | --- |
| `admin` | `/admin/dashboard` |
| `seller` | `/seller/dashboard` |
| `customer` | `/storefront` |

## Requirements

- A user has exactly one role: `admin`, `seller`, or `customer`.
- Sellers belong to a store through `users.store_id` (the active store); admins and customers do not require a store.
- Store roles and permissions are separate from this account role: see `docs/features/store-memberships/SPEC.md`.
- A user logs in through `POST /login` with `email` and `password` using the standard Laravel session guard.
- `admin` users can access the admin dashboard and are refused the seller dashboard and storefront.
- `seller` users can access the seller dashboard and are refused the admin dashboard and storefront.
- `customer` users can access the storefront and are refused the admin and seller dashboards.
- A seller whose store has `status = suspended` cannot log in. The login request returns `403 Forbidden` and the session stays unauthenticated.
- An already authenticated seller whose store is suspended is refused access to seller routes with `403 Forbidden`.
- Unauthenticated requests to protected routes redirect to `/login`.
- A successful login redirects to the role's dashboard; a logout invalidates the session.

## Password reset

| Method | URI | Name |
| --- | --- | --- |
| GET | `/forgot-password` | `password.request` |
| POST | `/forgot-password` | `password.email` |
| GET | `/reset-password/{token}` | `password.reset` |
| POST | `/reset-password` | `password.store` |

- All four routes use the `guest` middleware. A signed-in user goes to `/`.
- `POST /forgot-password` needs a valid `email`. The app sends the reset link through the Laravel password broker with the `password_reset_tokens` table.
- An unknown email does not reveal whether an account exists: the response shows the broker's “کاربری با این ایمیل پیدا نشد.” error on the `email` key.
- The reset mail is the Persian `App\Notifications\ResetPasswordNotification`. It holds a signed link to `/reset-password/{token}?email=...` and is valid for 60 minutes.
- `POST /reset-password` needs `token`, `email`, and `password` (`min:8`, `confirmed`). A wrong or expired token returns the broker's “این لینک بازیابی رمز عبور معتبر نیست.” error.
- A successful reset hashes and saves the new password, refreshes the remember token, and redirects to `/login` with “رمز عبور شما تغییر کرد. اکنون می‌توانید وارد شوید.”.
- The reset flow works for every role; a suspended seller can reset the password but still cannot log in.
- Login, forgot-password, and reset-password pages share `layouts/auth` with the logo and the day/night theme toggle.
- The messages come from `lang/fa/passwords.php`.

## Out of Scope (this phase)

- Registration email verification.
- Customer self-registration is covered in `docs/features/registration/SPEC.md`.
- Two-factor authentication and password confirmation screens.
