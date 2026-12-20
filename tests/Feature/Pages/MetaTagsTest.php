<?php

namespace Tests\Feature\Pages;

use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class MetaTagsTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_has_meta_description_and_open_graph_tags(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('<meta name="description" content="تراز بازار پلتفرم فروش آنلاین و حسابداری', false);
        $response->assertSee('<meta property="og:type" content="website">', false);
        $response->assertSee('<meta property="og:site_name" content="تراز بازار">', false);
        $response->assertSee('<meta property="og:locale" content="fa_IR">', false);
        $response->assertSee('<meta property="og:title" content="صفحه اصلی — تراز بازار">', false);
        $response->assertSee('<meta property="og:url" content="'.url('/').'">', false);
        $response->assertSee('<meta property="og:image" content="', false);
        $response->assertSee('<meta name="twitter:card" content="summary_large_image">', false);
        $response->assertSee('<link rel="canonical" href="'.url('/').'">', false);
    }

    #[DataProvider('publicPageProvider')]
    public function test_public_page_has_its_own_meta_description(string $path, string $title, string $description): void
    {
        $response = $this->get($path);

        $response->assertOk();
        $response->assertSee('<title>'.$title.' — تراز بازار</title>', false);
        $response->assertSee('<meta name="description" content="'.$description.'">', false);
        $response->assertSee('<meta property="og:title" content="'.$title.' — تراز بازار">', false);
        $response->assertSee('<meta property="og:url" content="'.url($path).'">', false);
        $response->assertSee('<meta name="twitter:description" content="'.$description.'">', false);
    }

    /**
     * @return array<string, array{0: string, 1: string, 2: string}>
     */
    public static function publicPageProvider(): array
    {
        return [
            'about' => ['/about', 'درباره تراز بازار', 'تراز بازار را بشناسید: هدف ما ساده کردن فروش و حسابداری برای فروشندگان ایرانی است. تیم، داستان و مسیر ما را بخوانید.'],
            'features' => ['/features', 'امکانات تراز بازار', 'امکانات تراز بازار: مدیریت کالا و موجودی، صدور فاکتور فروش، حسابداری خودکار، گزارش‌های مالی و ویترین اختصاصی فروشگاه.'],
            'plans' => ['/plans', 'تعرفه‌ها و پلن‌ها', 'تعرفه‌های تراز بازار: پلن رایگان با ثبت تا ۵۰ کالا، ۵۰ فاکتور، ۱۰ دسته‌بندی و ۱۰۰ مشتری و پلن ویژه (Pro) بدون محدودیت و با افزودن اعضا. قیمت سالانه و جدول مقایسه کامل پلن‌ها.'],
            'faq' => ['/faq', 'پرسش‌های پرتکرار', 'پاسخ پرسش‌های پرتکرار تراز بازار: ساخت فروشگاه، محدودیت پلن رایگان، هزینه پلن ویژه (Pro) و راه‌های تماس با تیم پشتیبانی.'],
            'support' => ['/support', 'پشتیبانی', 'پشتیبانی تراز بازار: راه‌های تماس با تیم ما برای ساخت فروشگاه، فاکتور، حسابداری و ارتقا به پلن ویژه (Pro).'],
            'testimonials' => ['/testimonials', 'نظرات مشتریان', 'نظر فروشندگان درباره تراز بازار و تجربه‌شان از فروش، فاکتور و حسابداری در یک پنل. نظر خود را هم ثبت کنید.'],
        ];
    }
}
