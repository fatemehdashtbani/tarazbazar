# برنامه اجرا — صفحه اصلی (منو و آمار)

1. افزودن متد `home()` به `PageController` برای حساب کردن آمار از `Store`، `Product` و `Testimonial`.
2. تغییر مسیر `/` در `routes/web.php` از closure به `PageController::home()`.
3. ساخت پارشال منوی عمومی `layouts/partials/public-navigation.blade.php` با همه لینک‌های عمومی و استفاده از آن در صفحه‌های عمومی.
4. جابه‌جایی بخش نظرات به پس از بخش پلن‌ها در `welcome.blade.php` و افزودن دکمه‌های «مشاهده همه نظرات» و «ثبت نظر».
5. تست: `tests/Feature/Pages/HomePageTest.php` (لینک‌های منو، آمار از دیتابیس، نمایش و ترتیب نظرها، دکمه‌ها).
6. افزودن بخش کوتاه پرسش‌های پرتکرار و دکمه «همه پرسش‌ها» به `welcome.blade.php` و فرستادن `proAnnualPrice` از `PageController::home()`.
7. افزودن `width="936"` و `height="330"` به عکس‌های اسلایدر در `welcome.blade.php`.
8. محدود کردن نظرهای صفحه اصلی به ۳ و آوردن کادر جدا برای بخش‌های پلن‌ها، نظرات و پرسش‌های پرتکرار.
9. افزودن دکمه «رایگان شروع کنید» پیش از فوتر و خواندن سال فوتر از تاریخ سیستم با `App\Support\PersianDigits`.
10. رفع `aria-label` امتیاز با رقم فارسی.
11. توقف خودکار اسلایدر با موس و کیبورد، نام‌دار کردن نقطه‌ها، حذف حاشیه‌های منفی و افزودن `width`/`height` به عکس‌های امکانات، قدم‌ها و پلن‌ها.
12. بررسی: `vendor/bin/pint --dirty --format agent` و `php artisan test --compact tests/Feature/Pages`.
