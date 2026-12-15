<?php

namespace Tests\Feature\Pages;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PlansPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_plans_page_loads_with_config_price(): void
    {
        config(['plans.pro.annual_price_rial' => 79_000_000]);

        $response = $this->get('/plans');

        $response->assertOk();
        $response->assertSee('تعرفه‌ها و پلن‌ها');
        $response->assertSee('پلن رایگان');
        $response->assertSee('پلن ویژه (Pro)');
        $response->assertSee('7,900,000');
        $response->assertSee('حداکثر ۵۰ کالا');
        $response->assertSee('نامحدود');
        $response->assertSee(route('support'), false);
    }

    public function test_plans_page_reads_price_from_config(): void
    {
        config(['plans.pro.annual_price_rial' => 120_000_000]);

        $response = $this->get('/plans');

        $response->assertOk();
        $response->assertSee('12,000,000');
        $response->assertDontSee('7,900,000');
    }

    public function test_footer_and_home_link_to_plans_page(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee(route('plans'), false);
        $response->assertSee('مقایسه کامل پلن‌ها');
    }
}
