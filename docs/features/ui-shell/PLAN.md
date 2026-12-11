# Panel Layouts & Day/Night Theme — Plan

## Layouts

- `layouts/panel.blade.php` holds the shell: sidebar, brand block, context block, navigation slot, logout form, header, mobile drawer, and flash messages.
- `layouts/seller.blade.php` and `layouts/admin.blade.php` extend the panel layout and define the brand and navigation items.
- `layouts/auth.blade.php` holds the shared login, register, forgot-password, and reset-password shell.
- `layouts/shop.blade.php` holds the public storefront shell.
- `layouts/partials/theme-toggle.blade.php` holds the shared theme button and both icons.

## Theme script

- An inline script in each layout reads `localStorage['panel-theme']` and adds `dark` to `<html>` before first paint.
- A second inline script binds `#panel-theme-toggle` and writes the new value back to `localStorage`.
- The auth layout also binds every `[data-password-toggle]` button to the matching password input.

## Mobile panel

- The sidebar starts off-screen with `translate-x-full` and moves in with `translate-x-0`.
- `[data-panel-open]` and `[data-panel-close]` elements and the Escape key control the drawer.
- The overlay hides the page and blocks scroll while the drawer is open.

## Storefront search

- The search icon `#shop-search-toggle` toggles `#shop-search-form`.
- The form submits `GET` to `shop.show` with the `q` parameter.
- The server renders the form open when `q` is present and focuses the input when the icon opens it.

## TDD Order

1. Existing page tests cover each screen through these layouts.
2. Storefront search behavior is covered by `tests/Feature/Storefront/StorefrontSearchTest.php`.
3. Run the affected tests and `npm run build` after a layout or style change.
