<?php

namespace Tests\Feature\Pages;

use App\Models\Product;
use App\Models\Store;
use App\Models\Testimonial;
use App\Support\PersianDigits;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomePageTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_navigation_links_to_public_pages(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee(route('plans'), false);
        $response->assertSee(route('support'), false);
        $response->assertSee(route('faq'), false);
        $response->assertSee(route('testimonials'), false);
        $response->assertSee('تعرفه‌ها و پلن‌ها');
        $response->assertSee('پرسش‌های پرتکرار');
        $response->assertSee('نظرات مشتریان');
        $response->assertSee('پشتیبانی');
    }

    public function test_home_shows_at_most_three_testimonials(): void
    {
        for ($i = 1; $i <= 8; $i++) {
            Testimonial::factory()->create(['body' => "نظر شماره {$i}"]);
        }

        $response = $this->get('/');

        $response->assertOk();
        $response->assertViewHas('testimonials', fn ($testimonials): bool => $testimonials->count() === 3);
    }

    public function test_home_shows_faq_preview_with_all_questions_link(): void
    {
        config(['plans.pro.annual_price_rial' => 79_000_000]);

        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('id="faq-preview"', false);
        $response->assertSee('چطور فروشگاه بسازم؟');
        $response->assertSee('پلن رایگان چه محدودیتی دارد؟');
        $response->assertSee('هزینه پلن ویژه (Pro) چقدر است؟');
        $response->assertSee('7,900,000');
        $response->assertSee('چطور با تیم تراز بازار تماس بگیرم؟');
        $response->assertSee('همه پرسش‌ها');
    }

    public function test_home_stats_are_computed_from_database(): void
    {
        $activeStore = Store::factory()->create();
        Store::factory()->count(6)->create();
        Store::factory()->suspended()->create();

        Product::factory()->count(13)->for($activeStore)->create();
        Product::factory()->for($activeStore)->create()->delete();

        Testimonial::factory()->create(['rating' => 5]);
        Testimonial::factory()->create(['rating' => 4]);
        Testimonial::factory()->pending()->create(['rating' => 1]);

        $response = $this->get('/');

        $response->assertOk();
        $response->assertViewHas('stats', [
            'activeStores' => 7,
            'products' => 13,
            'satisfaction' => 90,
        ]);
        $response->assertSee('90٪');
    }

    public function test_home_shows_only_approved_testimonials(): void
    {
        Testimonial::factory()->create([
            'author_name' => 'مشتری تاییدشده',
            'author_title' => 'فروشنده پوشاک',
            'body' => 'متن نظر تاییدشده',
            'rating' => 5,
        ]);
        Testimonial::factory()->pending()->create([
            'author_name' => 'مشتری تاییدنشده',
            'body' => 'متن نظر تاییدنشده',
        ]);

        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('نظرات مشتریان');
        $response->assertSee('مشتری تاییدشده');
        $response->assertSee('متن نظر تاییدشده');
        $response->assertDontSee('مشتری تاییدنشده');
        $response->assertDontSee('متن نظر تاییدنشده');
    }

    public function test_home_shows_testimonials_after_plans_with_action_buttons(): void
    {
        Testimonial::factory()->create(['body' => 'متن نظر برای ترتیب']);

        $response = $this->get('/');

        $response->assertOk();
        $response->assertSeeInOrder(['id="plans"', 'id="testimonials"'], false);
        $response->assertSee('مشاهده همه نظرات');
        $response->assertSee('ثبت نظر');
        $response->assertSee(route('testimonials'), false);
    }

    public function test_home_shows_free_start_button_before_footer(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('رایگان شروع کنید');
        $response->assertSeeInOrder(['رایگان شروع کنید', 'تمامی حقوق محفوظ است']);
    }

    public function test_footer_year_comes_from_current_date(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('© '.PersianDigits::of(now()->year).' ترازبازار');
    }
}
