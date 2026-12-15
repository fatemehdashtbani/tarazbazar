# برنامه اجرا — متا و Open Graph

1. افزودن بلوک `@php` در `layouts/home.blade.php` برای خواندن عنوان صفحه، توضیح کوتاه، عکس پیش‌نمایش و نشانی جاری.
2. جای‌گذاری `meta description`، `canonical`، برچسب‌های `og:*` و `twitter:*` در `<head>`.
3. استفاده از همان عنوان در تگ `<title>`.
4. افزودن `@section('meta_description', '...')` به صفحه‌های `welcome`, `about`, `features`, `plans`, `faq`, `support`, `testimonials`.
5. تست: `tests/Feature/Pages/MetaTagsTest.php` (برچسب‌های صفحه اصلی و عنوان و توضیح هر صفحه عمومی).
6. بررسی: `vendor/bin/pint --dirty --format agent` و `php artisan test --compact tests/Feature/Pages`.
