<?php

namespace Tests\Feature\Admin;

use App\Enums\SupportTicketStatus;
use App\Models\SupportTicket;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminContentAndSupportTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_approve_and_reject_testimonials_before_public_display(): void
    {
        $admin = User::factory()->admin()->create();
        $pending = Testimonial::factory()->pending()->create([
            'author_name' => 'Pending Author',
            'body' => 'This pending testimonial should be hidden from the homepage.',
        ]);

        $this->get('/')->assertOk()->assertDontSee('Pending Author');

        $this->actingAs($admin)
            ->get(route('admin.testimonials.index'))
            ->assertOk()
            ->assertSee('صف بررسی نظرات')
            ->assertSee('Pending Author');

        $this->actingAs($admin)
            ->patch(route('admin.testimonials.approve', $pending))
            ->assertRedirect(route('admin.testimonials.index'));

        $pending->refresh();
        $this->assertTrue($pending->is_approved);
        $this->assertNull($pending->rejected_at);
        $this->assertDatabaseHas('audit_logs', ['action' => 'testimonial.approved', 'subject_id' => $pending->id]);
        $this->get('/')->assertOk()->assertSee('Pending Author');

        $this->actingAs($admin)
            ->patch(route('admin.testimonials.reject', $pending))
            ->assertRedirect(route('admin.testimonials.index'));

        $pending->refresh();
        $this->assertFalse($pending->is_approved);
        $this->assertNotNull($pending->rejected_at);
        $this->assertDatabaseHas('audit_logs', ['action' => 'testimonial.rejected', 'subject_id' => $pending->id]);
        $this->get('/')->assertOk()->assertDontSee('Pending Author');
    }

    public function test_visitor_can_send_support_message_and_admin_can_reply_and_change_status(): void
    {
        $this->get(route('support'))
            ->assertOk()
            ->assertSee('ارسال پیام به پشتیبانی')
            ->assertSee(route('support.store'), false);

        $this->post(route('support.store'), [
            'name' => 'Sara Buyer',
            'email' => 'Sara@Example.com',
            'phone' => '09121234567',
            'subject' => 'سوال درباره فاکتور',
            'message' => 'سلام، چطور فاکتور فروش ثبت کنم؟',
        ])->assertRedirect(route('support'));

        $ticket = SupportTicket::query()->firstOrFail();

        $this->assertSame(SupportTicketStatus::Open, $ticket->status);
        $this->assertSame('sara@example.com', $ticket->email);

        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get(route('admin.support-tickets.index'))
            ->assertOk()
            ->assertSee('صندوق تیکت‌های پشتیبانی')
            ->assertSee('سوال درباره فاکتور')
            ->assertSee('Sara Buyer');

        $this->actingAs($admin)
            ->get(route('admin.support-tickets.show', $ticket))
            ->assertOk()
            ->assertSee('سلام، چطور فاکتور فروش ثبت کنم؟');

        $this->actingAs($admin)
            ->patch(route('admin.support-tickets.update', $ticket), [
                'status' => SupportTicketStatus::Closed->value,
                'reply' => 'از منوی ثبت عملیات انبار استفاده کنید.',
            ])
            ->assertRedirect(route('admin.support-tickets.show', $ticket));

        $ticket->refresh();

        $this->assertSame(SupportTicketStatus::Closed, $ticket->status);
        $this->assertSame('از منوی ثبت عملیات انبار استفاده کنید.', $ticket->reply);
        $this->assertNotNull($ticket->replied_at);
        $this->assertSame($admin->id, $ticket->replied_by);
        $this->assertDatabaseHas('audit_logs', ['action' => 'support.ticket.updated', 'subject_id' => $ticket->id]);

        $this->actingAs($admin)
            ->get(route('admin.support-tickets.show', $ticket))
            ->assertOk()
            ->assertSee('بسته شده')
            ->assertSee('از منوی ثبت عملیات انبار استفاده کنید.');
    }

    public function test_support_message_is_validated(): void
    {
        $this->post(route('support.store'), [
            'name' => '',
            'subject' => '',
            'message' => 'کوتاه',
        ])->assertSessionHasErrors(['name', 'subject', 'message']);

        $this->assertDatabaseCount('support_tickets', 0);
    }
}
