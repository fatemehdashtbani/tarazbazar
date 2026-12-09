# Persian Localization (RTL) — Plan

1. Replace every `<html lang="en">` with `<html lang="fa" dir="rtl">` across `resources/views` (layouts, auth, seller, shop, welcome, storefront placeholder).
2. Add Vazirmatn `<link>` tags (preconnect + stylesheet) to `layouts/admin`, `layouts/shop`, `auth/login`, and `welcome`; drop the now-unused `@fonts` directive.
3. Set `--font-sans: 'Vazirmatn', …` in `resources/css/app.css` and rebuild assets.
4. Translate the shop layout, product grid, cart, checkout, and order history copy; translate the login form; leave admin copy untouched.
5. Add feature tests that assert `lang="fa"`, `dir="rtl"`, the font link, and Persian key labels on the storefront, checkout, and login pages.
