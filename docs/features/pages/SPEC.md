# Home Pages (About & Features) — Spec

## Routes

| Method | URI | Name | View |
| --- | --- | --- | --- |
| GET | `/about` | `about` | `about.blade.php` |
| GET | `/features` | `features` | `features.blade.php` |

- Both pages use `layouts/home.blade.php` and share the home sidebar navigation.
- Route name aliases `pages.about`, `home.about` (about) and `pages.features`, `home.features` (features) also resolve to the same URIs.

## Content

- `/about` shows the “درباره تراز بازار” text (platform description, goal, target audience).
- `/features` shows the “امکانات تراز بازار” grid of feature cards.

## Navigation

- The home sidebar links “درباره تراز بازار” to `route('about')` and “امکانات تراز بازار” to `route('features')`.