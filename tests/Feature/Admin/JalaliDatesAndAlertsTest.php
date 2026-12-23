<?php

namespace Tests\Feature\Admin;

use App\Models\AuditLog;
use App\Models\Store;
use App\Models\SupportTicket;
use App\Models\User;
use App\Support\JalaliDate;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class JalaliDatesAndAlertsTest extends TestCase
{
    use RefreshDatabase;

    public function test_panel_top_bar_shows_persian_date_and_weekday_on_admin_and_seller_pages(): void
    {
        $this->travelTo(Carbon::parse('2026-12-22 10:00:00'));

        $expected = JalaliDate::format(now(), '{l} {j} {M} {Y} — {H}:{i}');
        $this->assertStringContainsString('سه‌شنبه', $expected);
        $this->assertStringContainsString('۱۰:۰۰', $expected);

        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee($expected);

        $store = Store::factory()->create();
        $seller = User::factory()->seller($store)->create();

        $this->actingAs($seller)
            ->get(route('seller.dashboard'))
            ->assertOk()
            ->assertSee($expected);
    }

    public function test_reports_and_audit_logs_accept_and_show_jalali_date_filters(): void
    {
        $this->travelTo(Carbon::parse('2026-12-22 10:00:00'));

        $admin = User::factory()->admin()->create();
        $store = Store::factory()->create(['name' => 'Date Filter Shop']);

        $this->actingAs($admin)->patch(route('admin.stores.status.update', $store), [
            'status' => 'suspended',
            'reason' => 'قدیمی',
        ]);
        AuditLog::query()->where('action', 'store.status.updated')->update(['created_at' => now()->subDays(40)]);

        $this->actingAs($admin)->patch(route('admin.stores.status.update', $store), ['status' => 'active']);

        $from = JalaliDate::format(now()->subDays(2), '{Y}/{m}/{d}');
        $to = JalaliDate::format(now(), '{Y}/{m}/{d}');

        $this->actingAs($admin)
            ->get(route('admin.audit-logs.index', ['from' => $from, 'to' => $to]))
            ->assertOk()
            ->assertViewHas('from', $from)
            ->assertViewHas('to', $to)
            ->assertSee('تغییر وضعیت فروشگاه')
            ->assertDontSee('قدیمی');

        $this->actingAs($admin)
            ->get(route('admin.reports.index', ['from' => $from, 'to' => $to]))
            ->assertOk()
            ->assertViewHas('from', $from)
            ->assertViewHas('to', $to)
            ->assertSee($from)
            ->assertSee($to);
    }

    public function test_admin_pages_render_ticket_and_audit_dates_in_jalali(): void
    {
        $this->travelTo(Carbon::parse('2026-12-22 10:00:00'));

        $admin = User::factory()->admin()->create();
        $ticket = SupportTicket::query()->create([
            'name' => 'Date Person',
            'email' => 'date@example.com',
            'phone' => '09120000000',
            'subject' => 'Date subject',
            'message' => 'Date body',
            'status' => 'open',
        ]);
        $ticket->forceFill(['created_at' => Carbon::parse('2026-12-20 08:30:00')])->save();

        $expectedTicketDate = '۱۴۰۵/۰۹/۲۹ ۰۸:۳۰';
        $this->assertSame($expectedTicketDate, JalaliDate::format($ticket->created_at, '{Y}/{m}/{d} {H}:{i}'));

        $this->actingAs($admin)
            ->get(route('admin.notifications.index'))
            ->assertOk()
            ->assertSee($expectedTicketDate);

        $this->actingAs($admin)
            ->get(route('admin.support-tickets.index'))
            ->assertOk()
            ->assertSee($expectedTicketDate);

        $this->actingAs($admin)->patch(route('admin.stores.status.update', Store::factory()->create()), [
            'status' => 'suspended',
            'reason' => 'آزمایش تاریخ',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.audit-logs.index'))
            ->assertOk()
            ->assertSee('۱۴۰۵/۱۰/۰۱');
    }
}
