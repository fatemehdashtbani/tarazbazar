# Persian Localization (RTL) — Spec

## Scope

- Every Blade document is Persian-first: `<html lang="fa" dir="rtl">`.
- Vazirmatn is loaded from Google Fonts in the admin and shop layouts, the login page, and the welcome page; `--font-sans` in `resources/css/app.css` starts with `'Vazirmatn'`.
- Storefront surfaces are translated: product grid, cart, checkout, order history, and the login form.
- The admin panel keeps its English copy for now (explicitly out of scope), but it renders right-to-left.

## Rules

- Persian text is written directly in the Blade templates; no translation layer is introduced yet.
- Layout direction is set on the document, so all Tailwind logical utilities (`text-right`, `ml-*`, etc.) follow the RTL flow.
- Latin numerals are used for money and identifiers to keep accounting values unambiguous; grouping is added with `number_format`.

## Out of scope

- `lang/fa` translation files, locale switching, and Persian (Jalali) date formatting.
- Translating seller/admin CRUD screens.
- Localizing vendor validation messages.
