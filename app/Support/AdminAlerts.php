<?php

namespace App\Support;

use App\Enums\StorePlan;
use App\Enums\SupportTicketStatus;
use App\Models\Store;
use App\Models\SupportTicket;
use App\Models\Testimonial;
use Illuminate\Database\Eloquent\Builder;

class AdminAlerts
{
    /**
     * Days after creation when an unanswered open ticket becomes long-standing.
     */
    public const STALE_TICKET_DAYS = 3;

    /**
     * Days before the Pro expiry when a store appears in expiry alerts.
     */
    public const EXPIRY_WARNING_DAYS = 30;

    /**
     * Get the counts shown in the sidebar notification badges.
     *
     * @return array{open_tickets: int, stale_tickets: int, pending_testimonials: int, expiring_stores: int, total: int}
     */
    public function summary(): array
    {
        $unanswered = SupportTicket::query()
            ->whereIn('status', [SupportTicketStatus::Open, SupportTicketStatus::InReview])
            ->where(function (Builder $query): void {
                $query->whereNull('reply')->orWhere('reply', '');
            });

        $openTickets = (clone $unanswered)->count();
        $staleTickets = (clone $unanswered)
            ->where('created_at', '<=', now()->subDays(self::STALE_TICKET_DAYS))
            ->count();

        $pendingTestimonials = Testimonial::query()->pending()->count();

        $expiringStores = Store::query()
            ->where('plan', StorePlan::Pro)
            ->whereNotNull('pro_expires_at')
            ->where('pro_expires_at', '<=', now()->addDays(self::EXPIRY_WARNING_DAYS))
            ->count();

        return [
            'open_tickets' => $openTickets,
            'stale_tickets' => $staleTickets,
            'pending_testimonials' => $pendingTestimonials,
            'expiring_stores' => $expiringStores,
            'total' => $staleTickets + $expiringStores + $pendingTestimonials,
        ];
    }
}
