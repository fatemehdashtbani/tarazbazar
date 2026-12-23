<?php

namespace Tests\Feature\Admin;

use App\Models\AuditLog;
use App\Models\Coupon;
use App\Models\PlanPriceHistory;
use App\Models\Store;
use App\Models\SubscriptionPayment;
use App\Models\SupportTicket;
use App\Models\Testimonial;
use App\Models\User;
use App\Notifications\SupportTicketReplyNotification;
use App\Support\AdminAlerts;
use App\Support\JalaliDate;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminContentAndBillingExtrasTest extends TestCase
{
    use RefreshDatabase;

    public function test_ticket_reply_sends_email_and_saves_attachments_and_internal_note(): void
    {
        Notification::fake();
        Storage::fake('local');

        $admin = User::factory()->admin()->create();
        $ticket = SupportTicket::query()->create([
            'name' => 'Customer',
            'email' => 'customer@example.com',
            'phone' => '09120000000',
            'subject' => 'Need help',
            'message' => 'My ticket message',
            'status' => 'open',
        ]);
        $file = UploadedFile::fake()->create('guide.pdf', 100, 'application/pdf');

        $this->actingAs($admin)
            ->patch(route('admin.support-tickets.update', $ticket), [
                'status' => 'closed',
                'reply' => 'مشکل شما برطرف شد.',
                'internal_note' => 'یادداشت محرمانه مدیر',
                'attachments' => [$file],
            ])
            ->assertRedirect(route('admin.support-tickets.show', $ticket))
            ->assertSessionHasNoErrors();

        $ticket->refresh();
        $this->assertSame('مشکل شما برطرف شد.', $ticket->reply);
        $this->assertSame('یادداشت محرمانه مدیر', $ticket->internal_note);
        $this->assertSame(1, $ticket->attachments()->count());

        $attachment = $ticket->attachments()->firstOrFail();
        $this->assertSame('guide.pdf', $attachment->original_name);
        Storage::disk('local')->assertExists($attachment->path);

        Notification::assertSentOnDemand(SupportTicketReplyNotification::class, function (SupportTicketReplyNotification $notification, array $channels, object $notifiable) use ($attachment): bool {
            return $notifiable->routes['mail'] === 'customer@example.com'
                && $notification->ticket->is($attachment->ticket)
                && count($notification->attachments) === 1;
        });

        $this->actingAs($admin)
            ->get(route('admin.support-tickets.show', $ticket))
            ->assertOk()
            ->assertSee('یادداشت محرمانه مدیر')
            ->assertSee('guide.pdf');

        $this->actingAs($admin)
            ->get(route('admin.support-tickets.attachments.download', [$ticket, $attachment]))
            ->assertOk()
            ->assertDownload('guide.pdf');

        $this->get(route('support.track', ['code' => $ticket->tracking_code]))
            ->assertOk()
            ->assertSee('مشکل شما برطرف شد.')
            ->assertSee('guide.pdf')
            ->assertDontSee('یادداشت محرمانه مدیر');

        $this->get(route('support.track.attachment', ['attachment' => $attachment, 'code' => $ticket->tracking_code]))
            ->assertOk()
            ->assertDownload('guide.pdf');

        $this->get(route('support.track.attachment', ['attachment' => $attachment, 'code' => 'WRONGCODE']))
            ->assertNotFound();
    }

    public function test_internal_note_only_update_does_not_send_reply_email(): void
    {
        Notification::fake();
        $admin = User::factory()->admin()->create();
        $ticket = SupportTicket::query()->create([
            'name' => 'Customer',
            'email' => 'customer@example.com',
            'phone' => '09120000000',
            'subject' => 'Subject',
            'message' => 'Message body',
            'status' => 'open',
        ]);

        $this->actingAs($admin)
            ->patch(route('admin.support-tickets.update', $ticket), [
                'status' => 'in_review',
                'internal_note' => 'پیگیری شود',
            ])
            ->assertRedirect(route('admin.support-tickets.show', $ticket));

        Notification::assertNothingSent();
        $this->assertSame('پیگیری شود', $ticket->fresh()->internal_note);
    }

    public function test_coupon_can_be_edited_deleted_and_uses_jalali_dates(): void
    {
        $admin = User::factory()->admin()->create();
        $coupon = Coupon::query()->create([
            'code' => 'OLD10',
            'percent' => 10,
            'max_uses' => 5,
            'expires_at' => now()->addDays(10)->endOfDay(),
            'is_active' => true,
        ]);

        $this->assertSame('2026-12-31', JalaliDate::parse('۱۴۰۵/۱۰/۱۰')?->format('Y-m-d'));
        $this->assertSame('2026-12-31', JalaliDate::parse('2026-12-31')?->format('Y-m-d'));

        $this->actingAs($admin)
            ->get(route('admin.plans.index'))
            ->assertOk()
            ->assertSee('ویرایش')
            ->assertSee('حذف')
            ->assertSee(JalaliDate::format($coupon->expires_at, '{Y}/{m}/{d}'));

        $this->actingAs($admin)
            ->get(route('admin.plans.coupons.edit', $coupon))
            ->assertOk()
            ->assertSee('OLD10');

        $this->actingAs($admin)
            ->put(route('admin.plans.coupons.update', $coupon), [
                'code' => 'new25',
                'percent' => 25,
                'max_uses' => 20,
                'expires_at' => '۱۴۰۵/۱۰/۱۰',
            ])
            ->assertRedirect(route('admin.plans.index'))
            ->assertSessionHasNoErrors();

        $coupon->refresh();
        $this->assertSame('NEW25', $coupon->code);
        $this->assertSame(25, $coupon->percent);
        $this->assertSame(20, $coupon->max_uses);
        $this->assertSame('2026-12-31', $coupon->expires_at?->format('Y-m-d'));
        $this->assertDatabaseHas('audit_logs', ['action' => 'coupon.updated', 'subject_id' => $coupon->id]);

        $payment = SubscriptionPayment::query()->create([
            'store_id' => Store::factory()->create()->id,
            'coupon_id' => $coupon->id,
            'amount' => 1000,
            'discount_amount' => 250,
            'paid_at' => now(),
        ]);

        $this->actingAs($admin)
            ->put(route('admin.plans.coupons.update', $coupon), [
                'code' => 'NEW25',
                'percent' => 25,
                'expires_at' => 'not-a-date',
            ])
            ->assertSessionHasErrors('expires_at');

        $this->actingAs($admin)
            ->delete(route('admin.plans.coupons.destroy', $coupon))
            ->assertRedirect(route('admin.plans.index'));

        $this->assertNull(Coupon::query()->find($coupon->id));
        $this->assertNull($payment->fresh()->coupon_id);
        $this->assertSame(250, (int) $payment->fresh()->discount_amount);
        $this->assertDatabaseHas('audit_logs', ['action' => 'coupon.deleted']);
    }

    public function test_changing_pro_price_records_price_history(): void
    {
        $admin = User::factory()->admin()->create(['name' => 'Price Admin']);

        $this->actingAs($admin)
            ->put(route('admin.plans.update'), [
                'price_toman' => 9500000,
                'limits' => [
                    'free' => ['products' => 50, 'invoices' => 50, 'categories' => 10, 'customers' => 100, 'members' => 0],
                    'pro' => ['products' => null, 'invoices' => null, 'categories' => null, 'customers' => null, 'members' => null],
                ],
            ])
            ->assertRedirect(route('admin.plans.index'))
            ->assertSessionHasNoErrors();

        $history = PlanPriceHistory::query()->firstOrFail();
        $this->assertSame(79_000_000, (int) $history->old_price_rial);
        $this->assertSame(95_000_000, (int) $history->new_price_rial);
        $this->assertSame($admin->id, (int) $history->changed_by);
        $this->assertDatabaseHas('audit_logs', ['action' => 'plan.price.updated']);

        $this->actingAs($admin)
            ->get(route('admin.plans.index'))
            ->assertOk()
            ->assertSee('تاریخچه قیمت پلن Pro')
            ->assertSee('7,900,000')
            ->assertSee('9,500,000')
            ->assertSee('Price Admin');
    }

    public function test_financial_report_csv_and_date_filters_work_for_reports_and_audit_logs(): void
    {
        $admin = User::factory()->admin()->create(['name' => 'Filter Admin']);
        $store = Store::factory()->create(['name' => 'Filter Shop']);
        $this->actingAs($admin)->patch(route('admin.stores.status.update', $store), [
            'status' => 'suspended',
            'reason' => 'تست قدیمی',
        ]);
        AuditLog::query()->where('action', 'store.status.updated')->update(['created_at' => now()->subDays(40)]);

        $this->actingAs($admin)->patch(route('admin.stores.status.update', $store), [
            'status' => 'active',
        ]);

        $from = now()->subDays(2)->format('Y-m-d');
        $to = now()->format('Y-m-d');

        $this->actingAs($admin)
            ->get(route('admin.audit-logs.index', ['from' => $from, 'to' => $to]))
            ->assertOk()
            ->assertSee('تغییر وضعیت فروشگاه')
            ->assertDontSee('تست قدیمی');

        $this->actingAs($admin)
            ->get(route('admin.audit-logs.index', ['from' => now()->subDays(50)->format('Y-m-d'), 'to' => now()->subDays(30)->format('Y-m-d')]))
            ->assertOk()
            ->assertSee('تست قدیمی')
            ->assertDontSee('از تعلیق‌شده به فعال');

        $csv = $this->actingAs($admin)->get(route('admin.reports.export', ['from' => $from, 'to' => $to]));
        $csv->assertOk();
        $csv->assertDownload('financial-report-'.now()->format('Y-m-d').'.csv');
        $content = $csv->streamedContent();
        $this->assertStringContainsString('کل فروش فروشگاه‌ها', $content);
        $this->assertStringContainsString('سهم پلن', $content);
        $this->assertStringContainsString('فروش ماه‌به‌ماه', $content);
    }

    public function test_sidebar_shows_notification_badge_counts(): void
    {
        $admin = User::factory()->admin()->create();
        $stale = SupportTicket::query()->create([
            'name' => 'Stale',
            'email' => 'stale@example.com',
            'phone' => '09120000000',
            'subject' => 'Old',
            'message' => 'Old open message',
            'status' => 'open',
        ]);
        $stale->forceFill(['created_at' => now()->subDays(5)])->save();

        Store::factory()->pro()->create(['pro_expires_at' => now()->addDays(10)]);
        $pendingTestimonial = Testimonial::factory()->pending()->create([
            'author_name' => 'Waiting Author',
            'body' => 'Waiting for approval',
        ]);

        $summary = app(AdminAlerts::class)->summary();
        $this->assertSame(1, $summary['open_tickets']);
        $this->assertSame(1, $summary['stale_tickets']);
        $this->assertSame(1, $summary['pending_testimonials']);
        $this->assertSame(1, $summary['expiring_stores']);
        $this->assertSame(3, $summary['total']);

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('title="تیکت‌های طولانی‌شده: 1 — فروشگاه‌های نزدیک انقضا: 1 — نظرات در انتظار بررسی: 1"', false)
            ->assertSee('title="نظرات در انتظار بررسی: 1"', false)
            ->assertSee('title="تیکت‌های باز بدون پاسخ: 1"', false)
            ->assertSee('۳');

        $this->actingAs($admin)
            ->get(route('admin.notifications.index'))
            ->assertOk()
            ->assertSee('نظرات در انتظار بررسی')
            ->assertSee('Waiting Author')
            ->assertViewHas('pendingTestimonials', fn ($testimonials): bool => $testimonials->contains($pendingTestimonial));
    }
}
