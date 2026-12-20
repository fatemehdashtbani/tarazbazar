# Seller Registration — Plan

1. RED tests for the register page, the successful seller registration (role, store defaults, slug, login, redirect), unique slugs, duplicate email, missing store name, and password confirmation.
2. `RegisterRequest` validating the form and authorizing guests only.
3. `RegisterController@create/store`; store + user creation wrapped in `DB::transaction()`, `Auth::login()` and `session()->regenerate()` afterwards.
4. Guest routes `register` / `register.store`, plus a registration link on the login page.
5. `auth/register.blade.php` in Persian, RTL, using the Vazirmatn CDN and Tailwind.
6. Persian copy for admin, seller, storefront placeholder, and welcome views; enum `label()` helpers for plan/status/invoice type.
7. Add the required `phone` field to both registration forms, store it on `users`, normalize Persian/Arabic digits, and validate the Iranian mobile format.
8. Full suite and Pint.
