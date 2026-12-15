<?php

namespace Database\Seeders;

use App\Models\Testimonial;
use Illuminate\Database\Seeder;

class TestimonialSeeder extends Seeder
{
    /**
     * Seed the sample customer testimonials.
     */
    public function run(): void
    {
        $testimonials = [
            [
                'author_name' => 'مریم رضایی',
                'author_title' => 'فروشنده پوشاک، تبریز',
                'body' => 'قبلاً فروش و حساب‌های فروشگاهم را در دو جا ثبت می‌کردم. حالا فاکتور و موجودی انبار در یک پنل است و کارم راحت‌تر شده.',
                'rating' => 5,
            ],
            [
                'author_name' => 'علی محمدی',
                'author_title' => 'فروشنده صنایع دستی، اصفهان',
                'body' => 'ثبت کالا ساده است و فروشگاه من بدون دانش فنی راه افتاد. مشتری‌ها محصولات را در همان صفحه می‌بینند.',
                'rating' => 4,
            ],
            [
                'author_name' => 'سارا کریمی',
                'author_title' => 'فروشنده مواد غذایی، مشهد',
                'body' => 'با هر فروش، موجودی انبار خودکار کم می‌شود. دیگر لازم نیست شب‌ها موجودی را دستی بشمارم.',
                'rating' => 5,
            ],
            [
                'author_name' => 'رضا تقوی',
                'author_title' => 'فروشنده لوازم خانگی، شیراز',
                'body' => 'گزارش فروش و فاکتورها را در لحظه می‌بینم. برای تصمیم‌های خرید و قیمت‌گذاری خیلی کمکم کرده است.',
                'rating' => 5,
            ],
            [
                'author_name' => 'نگار احمدی',
                'author_title' => 'فروشنده لوازم تحریر، تهران',
                'body' => 'پشتیبانی سریع پاسخ می‌دهد. وقتی برای تیم فروشگاهم عضو اضافه کردم، همه کارها منظم پیش رفت.',
                'rating' => 4,
            ],
            [
                'author_name' => 'حسین نوری',
                'author_title' => 'فروشنده قهوه و چای، رشت',
                'body' => 'با پلن رایگان شروع کردم و بعد به پلن ویژه رفتم. تعداد کالاها زیاد شد و دیگر محدودیتی ندارم.',
                'rating' => 5,
            ],
        ];

        foreach ($testimonials as $testimonial) {
            Testimonial::query()->firstOrCreate(
                ['author_name' => $testimonial['author_name']],
                [
                    ...$testimonial,
                    'is_approved' => true,
                ],
            );
        }
    }
}
