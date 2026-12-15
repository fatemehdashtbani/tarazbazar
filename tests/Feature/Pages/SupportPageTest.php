<?php

namespace Tests\Feature\Pages;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SupportPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_support_page_loads(): void
    {
        $response = $this->get('/support');

        $response->assertOk();
        $response->assertSee('پشتیبانی تراز بازار');
        $response->assertSee('info@tarazbazaar.ir');
        $response->assertSee('09987654321');
    }

    public function test_footer_links_to_support_page(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee(route('support'), false);
    }
}
