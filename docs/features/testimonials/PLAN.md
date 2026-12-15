# برنامه اجرا — نظرات مشتریان

1. ساخت مدل `Testimonial`، migration جدول `testimonials` و factory با وضعیت `pending()`.
2. افزودن scope `approved()` به مدل.
3. ساخت `TestimonialSeeder` با نظرهای نمونه و صدا زدن آن در `DatabaseSeeder`.
4. خواندن نظرهای تأییدشده در `PageController::home()` و نمایش بخش «نظرات مشتریان» پس از بخش پلن‌ها در `welcome.blade.php`.
5. استفاده از میانگین امتیاز نظرهای تأییدشده در آمار رضایت کاربران.
6. افزودن متد `testimonials()` به `PageController`، مسیرهای `GET/POST /testimonials`، `TestimonialController::store()` و `StoreTestimonialRequest`.
7. ساخت صفحه `resources/views/testimonials.blade.php` با فهرست همه نظرهای تأییدشده و فرم ثبت نظر.
8. افزودن دکمه‌های «مشاهده همه نظرات» و «ثبت نظر» به صفحه اصلی و لینک «نظرات مشتریان» به منوی عمومی.
9. تست: `tests/Feature/Pages/HomePageTest.php` و `tests/Feature/Pages/TestimonialsPageTest.php`.
10. بررسی: `vendor/bin/pint --dirty --format agent`، `php artisan migrate` و `php artisan test --compact tests/Feature/Pages`.
