<?php

namespace App\Http\Controllers\Admin;

use App\Enums\SupportTicketStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateSupportTicketRequest;
use App\Models\SupportTicket;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SupportTicketController extends Controller
{
    /**
     * List support tickets with a status filter.
     */
    public function index(Request $request): View
    {
        $status = SupportTicketStatus::tryFrom((string) $request->query('status', ''))?->value ?? '';

        $tickets = SupportTicket::query()
            ->when($status !== '', fn ($query) => $query->where('status', $status))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.support-tickets.index', [
            'tickets' => $tickets,
            'status' => $status,
            'counts' => [
                'all' => SupportTicket::query()->count(),
                'open' => SupportTicket::query()->where('status', SupportTicketStatus::Open)->count(),
                'in_review' => SupportTicket::query()->where('status', SupportTicketStatus::InReview)->count(),
                'closed' => SupportTicket::query()->where('status', SupportTicketStatus::Closed)->count(),
            ],
        ]);
    }

    /**
     * Show one support ticket and the reply form.
     */
    public function show(SupportTicket $ticket): View
    {
        return view('admin.support-tickets.show', [
            'ticket' => $ticket->load('replier'),
        ]);
    }

    /**
     * Update the ticket status and store the admin reply.
     */
    public function update(
        UpdateSupportTicketRequest $request,
        SupportTicket $ticket,
        AuditLogger $audit,
    ): RedirectResponse {
        $attributes = [
            'status' => SupportTicketStatus::from($request->validated('status')),
        ];

        $reply = trim((string) ($request->validated('reply') ?? ''));

        if ($reply !== '') {
            $attributes['reply'] = $reply;
            $attributes['replied_at'] = now();
            $attributes['replied_by'] = $request->user()->getKey();
        }

        $ticket->update($attributes);

        $audit->record(null, $request->user(), 'support.ticket.updated', $ticket, [
            'status' => $ticket->status->value,
            'replied' => $reply !== '',
            'subject' => $ticket->subject,
        ]);

        return redirect()
            ->route('admin.support-tickets.show', $ticket)
            ->with('status', 'تیکت پشتیبانی به‌روزرسانی شد.');
    }
}
