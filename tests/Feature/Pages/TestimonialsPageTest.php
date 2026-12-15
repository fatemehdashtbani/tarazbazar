<?php

namespace Tests\Feature\Pages;

use App\Models\Testimonial;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TestimonialsPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_testimonials_page_shows_only_approved_testimonials_with_form(): void
    {
        Testimonial::factory()->create([
            'author_name' => 'مشتری تاییدشده',
            'body' => 'متن نظر صفحه نظرات',
            'rating' => 4,
        ]);
        Testimonial::factory()->pending()->create([
            'author_name' => 'مشتری تاییدنشده',
            'body' => 'متن نظر تاییدنشده',
        ]);

        $response = $this->get('/testimonials');

        $response->assertOk();
        $response->assertSee('همه نظرات');
        $response->assertSee('مشتری تاییدشده');
        $response->assertSee('متن نظر صفحه نظرات');
        $response->assertDontSee('مشتری تاییدنشده');
        $response->assertDontSee('متن نظر تاییدنشده');
        $response->assertSee('ثبت نظر');
        $response->assertSee(route('testimonials.store'), false);
    }

    public function test_user_can_submit_testimonial_for_approval(): void
    {
        $response = $this->post('/testimonials', [
            'author_name' => 'مریم رضایی',
            'author_title' => 'فروشنده پوشاک',
            'rating' => 5,
            'body' => 'استفاده از این پنل کار فروش ما را ساده کرد.',
        ]);

        $response->assertRedirect(route('testimonials'));
        $response->assertSessionHas('status');

        $this->assertDatabaseHas('testimonials', [
            'author_name' => 'مریم رضایی',
            'author_title' => 'فروشنده پوشاک',
            'rating' => 5,
            'is_approved' => false,
        ]);

        $this->get('/testimonials')->assertDontSee('مریم رضایی');
    }

    public function test_testimonial_submission_is_validated(): void
    {
        $response = $this->post('/testimonials', [
            'author_name' => '',
            'rating' => 7,
            'body' => 'کوتاه',
        ]);

        $response->assertSessionHasErrors(['author_name', 'rating', 'body']);
        $this->assertDatabaseCount('testimonials', 0);
    }
}
