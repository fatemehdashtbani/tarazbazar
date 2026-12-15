# برنامه اجرا — صفحه تعرفه‌ها و پلن‌ها

1. ساخت `config/plans.php` با کلید `pro.annual_price_rial` و مقدار پیشنهادی SRS (۷۹٬۰۰۰٬۰۰۰ ریال).
2. افزودن متد `plans()` به `PageController` و مسیر `GET /plans` با نام `plans` در `routes/web.php` پیش از گروه `shop.*`.
3. ساخت `resources/views/plans.blade.php` با طرح `layouts.home`، دو کارت پلن، جدول مقایسه، پرسش‌های پرتکرار و فوتر مشترک.
4. تغییر لینک «تعرفه‌ها و پلن‌ها» در `layouts/partials/footer.blade.php` از `/#plans` به `route('plans')`.
5. افزودن دکمه «مقایسه کامل پلن‌ها» به بخش پلن‌های `welcome.blade.php`.
6. تست: `tests/Feature/Pages/PlansPageTest.php` (باز شدن صفحه، خواندن قیمت از config، لینک فوتر و لینک صفحه اصلی).
7. بررسی: `vendor/bin/pint --dirty --format agent` و `php artisan test --compact tests/Feature/Pages`.
