# Home Pages (About & Features) — Plan

- `app/Http/Controllers/PageController.php` renders `about` and `features` views.
- `resources/views/about.blade.php` and `resources/views/features.blade.php` extend `layouts.home`.
- `resources/views/welcome.blade.php` sidebar links point to `route('about')` and `route('features')`.
- Routes registered in `routes/web.php` with name aliases for compatibility.