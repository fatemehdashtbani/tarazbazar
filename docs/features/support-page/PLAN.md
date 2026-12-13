# برنامه اجرا — صفحه پشتیبانی

1. افزودن متد `support()` به `PageController` و مسیر `GET /support` با نام `support` در `routes/web.php`.
2. ساخت `resources/views/support.blade.php` با طرح `layouts.home` و فوتر مشترک.
3. تغییر لینک «پشتیبانی» در `layouts/partials/footer.blade.php` از `mailto:` به `route('support')`.
4. حذف `divide-x` از شبکه فوتر و گذاشتن `border-r` روی ستون‌های دوم تا پنجم.
5. تست: `tests/Feature/Pages/SupportPageTest.php` (باز شدن صفحه و وجود لینک در فوتر).
6. بررسی: `vendor/bin/pint --dirty --format agent` و `php artisan test --compact tests/Feature/Pages`.
