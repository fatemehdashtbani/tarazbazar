# Panel Layouts & Day/Night Theme — Spec

## Layouts

The application shares four layout families instead of repeating markup in each page.

| Layout | Used by | Notes |
| --- | --- | --- |
| `layouts/panel.blade.php` | `layouts/seller`, `layouts/admin` | Sidebar, sticky header, mobile drawer, flash messages |
| `layouts/seller.blade.php` | seller pages | Panel layout with seller brand and navigation |
| `layouts/admin.blade.php` | admin pages | Panel layout with admin brand and navigation |
| `layouts/auth.blade.php` | `auth/login`, `auth/register`, `auth/forgot-password`, `auth/reset-password` | Two-column card: form on one side, product pitch on the other |
| `layouts/shop.blade.php` | public storefront pages | Header with brand, search, orders link, cart count, footer |

- The panel layout works on mobile and desktop: below `lg` the sidebar is a drawer that opens from the right, closes with the overlay, the close button, or the Escape key, and locks page scroll while it is open.
- The panel header keeps the menu button, the page title, the user name, and the theme toggle.
- The seller and admin layouts only provide `brand`, `context`, and `navigation` sections to the shared panel layout.
- The auth layout centers one card on a light or dark background. It includes the logo, a link to the home page, and the theme toggle.
- The storefront header shows the store name, the search icon, the “سفارش‌های من” link, the cart link with its item count, and the theme toggle.

## Day/night theme

- Every layout adds the `dark` class to `<html>` when the stored theme is `dark`, or when no theme is stored and the operating system prefers dark.
- The key is `panel-theme` in `localStorage`. The choice applies to the panel, admin, auth, and storefront pages.
- The toggle is `layouts/partials/theme-toggle.blade.php`: one sun icon in light mode and one moon icon in dark mode.
- The inline script runs before the body renders, so the page does not flash the wrong theme.

## Notes

- The layouts load the Vazirmatn font and `resources/css/app.css` through Vite.
- All layouts use `lang="fa"` and `dir="rtl"`.
- Each layout checks for the Vite manifest or the `hot` file before it calls `@vite`.
