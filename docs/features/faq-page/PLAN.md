# برنامه اجرا — صفحه پرسش‌های پرتکرار

1. افزودن متد `faq()` به `PageController`.
2. افزودن مسیر `GET /faq` با نام `faq` در `routes/web.php` پیش از گروه `shop.*`.
3. ساخت `resources/views/faq.blade.php` با طرح `layouts.home` و هشت پرسش و پاسخ.
4. افزودن لینک «پرسش‌های پرتکرار» به منوی کناری صفحه‌های عمومی (پارشال مشترک) و ستون «دسترسی سریع» در `layouts/partials/footer.blade.php`.
5. تغییر متن پرسش آخر به «چطور با تیم تراز بازار تماس بگیرم؟».
6. تست: `tests/Feature/Pages/FaqPageTest.php` (باز شدن صفحه، متن پرسش‌ها، لینک فوتر و منوی صفحه‌های عمومی).
7. بررسی: `vendor/bin/pint --dirty --format agent` و `php artisan test --compact tests/Feature/Pages`.
