<?php

namespace Tests\Feature\Admin;

use App\Enums\SupportTicketStatus;
use App\Models\Invoice;
use App\Models\Store;
use App\Models\SubscriptionPayment;
use App\Models\SupportTicket;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminManagementReportsTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_edit_reset_password_and_delete_another_admin(): void
    {
        $admin = User::factory()->admin()->create();
        $target = User::factory()->admin()->create([
            'name' => 'Target Admin',
            'email' => 'target@example.com',
            'phone' => '09120000000',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.admins.edit', $target))
            ->assertOk()
            ->assertSee('ویرایش Target Admin')
            ->assertSee('بازنشانی رمز عبور');

        $this->actingAs($admin)
            ->put(route('admin.admins.update', $target), [
                'name' => 'Renamed Admin',
                'email' => 'Renamed@Example.com',
                'phone' => '۰۹۱۲۱۱۱۱۱۱۱',
            ])
            ->assertRedirect(route('admin.admins.show', $target))
            ->assertSessionHasNoErrors();

        $target->refresh();
        $this->assertSame('Renamed Admin', $target->name);
        $this->assertSame('renamed@example.com', $target->email);
        $this->assertSame('09121111111', $target->phone);
        $this->assertDatabaseHas('audit_logs', [
            'actor_id' => $admin->id,
            'action' => 'admin.updated',
            'subject_id' => $target->id,
        ]);

        $this->actingAs($admin)
            ->put(route('admin.admins.password.update', $target), [
                'password' => 'NewPassword123!',
                'password_confirmation' => 'NewPassword123!',
            ])
            ->assertRedirect(route('admin.admins.show', $target))
            ->assertSessionHasNoErrors();

        $this->assertTrue(Hash::check('NewPassword123!', $target->fresh()->password));
        $this->assertDatabaseHas('audit_logs', [
            'actor_id' => $admin->id,
            'action' => 'admin.password_reset',
            'subject_id' => $target->id,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.audit-logs.index', ['type' => 'system']))
            ->assertOk()
            ->assertSee('ویرایش مدیر')
            ->assertSee('بازنشانی رمز مدیر');

        $this->actingAs($admin)
            ->get(route('admin.admins.index'))
            ->assertOk()
            ->assertSee('ویرایش')
            ->assertSee('حذف');

        $this->actingAs($admin)
            ->delete(route('admin.admins.destroy', $target))
            ->assertRedirect(route('admin.admins.index'));

        $this->assertNull(User::query()->find($target->id));
        $this->assertDatabaseHas('audit_logs', [
            'actor_id' => $admin->id,
            'action' => 'admin.deleted',
        ]);
    }

    public function test_admin_cannot_delete_themselves_and_last_admin_is_protected(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->delete(route('admin.admins.destroy', $admin))
            ->assertSessionHasErrors('admin');

        $this->assertNotNull($admin->fresh());

        $other = User::factory()->admin()->create();
        $other->delete();

        $second = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->delete(route('admin.admins.destroy', $second))
            ->assertRedirect(route('admin.admins.index'));

        $this->assertSame(1, User::query()->where('role', 'admin')->count());
    }

    public function test_admin_edit_validates_unique_email_and_rejects_non_admin(): void
    {
        $admin = User::factory()->admin()->create(['email' => 'taken@example.com']);
        $target = User::factory()->admin()->create(['email' => 'target@example.com']);
        $seller = User::factory()->seller()->create();

        $this->actingAs($admin)
            ->put(route('admin.admins.update', $target), [
                'name' => 'Target',
                'email' => 'taken@example.com',
                'phone' => '09121111111',
            ])
            ->assertSessionHasErrors('email');

        $this->actingAs($admin)
            ->put(route('admin.admins.update', $target), [
                'name' => 'Target',
                'email' => 'target@example.com',
                'phone' => '09121111111',
            ])
            ->assertSessionHasNoErrors();

        $this->actingAs($admin)->get(route('admin.admins.edit', $seller))->assertNotFound();
        $this->actingAs($seller)->put(route('admin.admins.update', $target), [])->assertForbidden();
        $this->actingAs($seller)->delete(route('admin.admins.destroy', $target))->assertForbidden();
    }

    public function test_search_filters_admins_tickets_testimonials_and_audit_logs(): void
    {
        $admin = User::factory()->admin()->create(['name' => 'Search Admin', 'email' => 'search@example.com']);
        $otherAdmin = User::factory()->admin()->create(['name' => 'Other Admin', 'email' => 'other@example.com']);

        $matchingTicket = SupportTicket::query()->create([
            'name' => 'Ticket Person',
            'email' => 'ticket-person@example.com',
            'phone' => '09121234567',
            'subject' => 'Invoice problem',
            'message' => 'My invoice is wrong',
            'status' => SupportTicketStatus::Open,
        ]);
        SupportTicket::query()->create([
            'name' => 'Another Sender',
            'email' => 'another@example.com',
            'phone' => '09120000000',
            'subject' => 'Other question',
            'message' => 'Nothing to match here',
            'status' => SupportTicketStatus::Open,
        ]);

        Testimonial::factory()->pending()->create(['author_name' => 'Zahra Customer', 'body' => 'Great experience with the store']);
        Testimonial::factory()->pending()->create(['author_name' => 'Unrelated Author', 'body' => 'Different body']);

        $store = Store::factory()->create(['name' => 'Search Market']);
        $this->actingAs($admin)->patch(route('admin.stores.status.update', $store), ['status' => 'suspended', 'reason' => 'تست']);

        $this->actingAs($admin)
            ->get(route('admin.admins.index', ['q' => 'search@example']))
            ->assertOk()
            ->assertSee('Search Admin')
            ->assertDontSee('Other Admin');

        $this->actingAs($admin)
            ->get(route('admin.support-tickets.index', ['q' => $matchingTicket->tracking_code]))
            ->assertOk()
            ->assertSee('Invoice problem')
            ->assertDontSee('Other question');

        $this->actingAs($admin)
            ->get(route('admin.support-tickets.index', ['q' => 'ticket-person']))
            ->assertOk()
            ->assertSee('Invoice problem');

        $this->actingAs($admin)
            ->get(route('admin.testimonials.index', ['q' => 'Zahra']))
            ->assertOk()
            ->assertSee('Zahra Customer')
            ->assertDontSee('Unrelated Author');

        $this->actingAs($admin)
            ->get(route('admin.audit-logs.index', ['q' => 'Search Market']))
            ->assertOk()
            ->assertSee('تغییر وضعیت فروشگاه')
            ->assertSee('Search Market');
    }

    public function test_financial_report_and_notifications_show_required_data(): void
    {
        $admin = User::factory()->admin()->create();

        $pro = Store::factory()->pro()->create([
            'name' => 'Pro Expiring Shop',
            'pro_expires_at' => now()->addDays(10),
        ]);
        $free = Store::factory()->create(['name' => 'Free Shop']);
        $expired = Store::factory()->pro()->create([
            'name' => 'Expired Pro Shop',
            'pro_expires_at' => now()->subDays(2),
        ]);

        Invoice::factory()->for($free)->create(['type' => 'sell', 'total_amount' => 250000]);
        Invoice::factory()->for($pro)->create(['type' => 'sell', 'total_amount' => 750000]);

        SubscriptionPayment::query()->create([
            'store_id' => $pro->id,
            'amount' => 500000,
            'paid_at' => now(),
            'recorded_by' => $admin->id,
        ]);

        $stale = SupportTicket::query()->create([
            'name' => 'Stale Ticket Person',
            'email' => 'stale@example.com',
            'phone' => '09120000000',
            'subject' => 'Old open ticket',
            'message' => 'Waiting for reply',
            'status' => SupportTicketStatus::Open,
        ]);
        $stale->forceFill(['created_at' => now()->subDays(5)])->save();
        $fresh = SupportTicket::query()->create([
            'name' => 'Fresh Ticket Person',
            'email' => 'fresh@example.com',
            'phone' => '09120000001',
            'subject' => 'New open ticket',
            'message' => 'Just sent',
            'status' => SupportTicketStatus::Open,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.reports.index'))
            ->assertOk()
            ->assertSee('گزارش مالی پلتفرم')
            ->assertSee('سهم پلن‌ها')
            ->assertSee('فروش ماه‌به‌ماه')
            ->assertSee('درآمد اشتراک به تفکیک ماه')
            ->assertSee('1,000,000')
            ->assertSee('500,000')
            ->assertSee('خروجی CSV پرداخت‌ها')
            ->assertSee('خروجی CSV تیکت‌ها');

        $this->actingAs($admin)
            ->get(route('admin.notifications.index'))
            ->assertOk()
            ->assertSee('اعلان‌ها و پیگیری‌ها')
            ->assertSee('Old open ticket')
            ->assertSee('New open ticket')
            ->assertSee('طولانی‌شده')
            ->assertSee('Pro Expiring Shop')
            ->assertSee('Expired Pro Shop')
            ->assertSee('منقضی شده')
            ->assertViewHas('openTickets', fn ($tickets): bool => $tickets->count() === 2)
            ->assertViewHas('staleTickets', fn ($tickets): bool => $tickets->count() === 1 && $tickets->first()->is($stale))
            ->assertViewHas('expiringStores', fn ($stores): bool => $stores->count() === 2 && $stores->first()['store']->is($expired));

        $this->assertFalse($stale->is($fresh));

        $seller = User::factory()->seller($free)->create();

        $this->actingAs($seller)
            ->get(route('admin.reports.index'))
            ->assertForbidden();
        $this->actingAs($seller)
            ->get(route('admin.notifications.index'))
            ->assertForbidden();
    }

    public function test_subscription_payments_and_support_tickets_csv_exports(): void
    {
        $admin = User::factory()->admin()->create(['name' => 'Export Admin']);
        $store = Store::factory()->pro()->create(['name' => 'CSV Shop']);

        SubscriptionPayment::query()->create([
            'store_id' => $store->id,
            'amount' => 900000,
            'discount_amount' => 100000,
            'paid_at' => now(),
            'note' => 'واریز تست',
            'recorded_by' => $admin->id,
        ]);

        SupportTicket::query()->create([
            'name' => 'CSV Ticket',
            'email' => 'csv@example.com',
            'phone' => '09120000000',
            'subject' => 'Export me',
            'message' => 'Ticket body for export',
            'status' => SupportTicketStatus::Open,
        ]);

        $payments = $this->actingAs($admin)->get(route('admin.plans.payments.export'));
        $payments->assertOk();
        $payments->assertDownload('subscription-payments-'.now()->format('Y-m-d').'.csv');
        $paymentCsv = $payments->streamedContent();
        $this->assertStringContainsString('CSV Shop', $paymentCsv);
        $this->assertStringContainsString('900000', $paymentCsv);

        $tickets = $this->actingAs($admin)->get(route('admin.support-tickets.export'));
        $tickets->assertOk();
        $tickets->assertDownload('support-tickets-'.now()->format('Y-m-d').'.csv');
        $ticketCsv = $tickets->streamedContent();
        $this->assertStringContainsString('Export me', $ticketCsv);
        $this->assertStringContainsString('Ticket body for export', $ticketCsv);

        $filtered = $this->actingAs($admin)->get(route('admin.support-tickets.export', ['status' => 'closed']));
        $filtered->assertOk();
        $this->assertStringNotContainsString('Export me', $filtered->streamedContent());
    }
}
