<?php

namespace Tests\Feature\Pages;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FaqPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_faq_page_loads(): void
    {
        config(['plans.pro.annual_price_rial' => 79_000_000]);

        $response = $this->get('/faq');

        $response->assertOk();
        $response->assertSee('پرسش‌های پرتکرار');
        $response->assertSee('چطور فروشگاه بسازم؟');
        $response->assertSee('پلن رایگان چه محدودیتی دارد؟');
        $response->assertSee('چطور با تیم تراز بازار تماس بگیرم؟');
        $response->assertDontSee('چطور با ما تماس بگیرم؟');
        $response->assertSee('7,900,000');
    }

    public function test_footer_quick_access_links_to_faq_page(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee(route('faq'), false);
        $response->assertSee('پرسش‌های پرتکرار');
    }

    public function test_public_page_sidebar_links_to_faq_page(): void
    {
        foreach (['/', '/about', '/features', '/plans', '/support', '/testimonials'] as $path) {
            $response = $this->get($path);

            $response->assertOk();
            $response->assertSee(route('faq'), false);
            $response->assertSee('پرسش‌های پرتکرار');
        }
    }
}
