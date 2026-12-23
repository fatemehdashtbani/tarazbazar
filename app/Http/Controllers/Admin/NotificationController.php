<?php

namespace App\Http\Controllers\Admin;

use App\Enums\StorePlan;
use App\Enums\SupportTicketStatus;
use App\Http\Controllers\Controller;
use App\Models\Store;
use App\Models\SupportTicket;
use App\Models\Testimonial;
use App\Support\AdminAlerts;
use Illuminate\View\View;

class NotificationController extends Controller
{
    /**
     * Display platform notifications: open and long-standing tickets, pending testimonials and stores near expiry.
     */
    public function index(): View
    {
        $staleThreshold = now()->subDays(AdminAlerts::STALE_TICKET_DAYS);

        $openTickets = SupportTicket::query()
            ->whereIn('status', [SupportTicketStatus::Open, SupportTicketStatus::InReview])
            ->orderBy('created_at')
            ->get();

        $staleTickets = $openTickets
            ->filter(fn (SupportTicket $ticket): bool => $ticket->created_at !== null
                && $ticket->created_at->lessThanOrEqualTo($staleThreshold)
                && blank($ticket->reply))
            ->values();

        $pendingTestimonials = Testimonial::query()
            ->pending()
            ->latest()
            ->get();

        $today = now()->startOfDay();

        $expiringStores = Store::query()
            ->where('plan', StorePlan::Pro)
            ->whereNotNull('pro_expires_at')
            ->where('pro_expires_at', '<=', now()->addDays(AdminAlerts::EXPIRY_WARNING_DAYS))
            ->orderBy('pro_expires_at')
            ->get()
            ->map(function (Store $store) use ($today): array {
                $daysLeft = (int) round($today->diffInDays($store->pro_expires_at->copy()->startOfDay(), false));

                return [
                    'store' => $store,
                    'days_left' => $daysLeft,
                    'expired' => $daysLeft < 0,
                ];
            });

        return view('admin.notifications.index', [
            'openTickets' => $openTickets,
            'staleTickets' => $staleTickets,
            'pendingTestimonials' => $pendingTestimonials,
            'staleTicketDays' => AdminAlerts::STALE_TICKET_DAYS,
            'expiringStores' => $expiringStores,
            'expiryWarningDays' => AdminAlerts::EXPIRY_WARNING_DAYS,
            'expiredCount' => $expiringStores->where('expired', true)->count(),
        ]);
    }
}
