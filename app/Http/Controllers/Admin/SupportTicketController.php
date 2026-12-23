<?php

namespace App\Http\Controllers\Admin;

use App\Enums\SupportTicketStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateSupportTicketRequest;
use App\Models\SupportTicket;
use App\Models\SupportTicketAttachment;
use App\Notifications\SupportTicketReplyNotification;
use App\Services\AuditLogger;
use App\Support\JalaliDate;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SupportTicketController extends Controller
{
    /**
     * List support tickets with a status filter and a search term.
     */
    public function index(Request $request): View
    {
        $status = SupportTicketStatus::tryFrom((string) $request->query('status', ''))?->value ?? '';
        $search = trim((string) $request->query('q', ''));

        $tickets = $this->filteredQuery($status, $search)
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.support-tickets.index', [
            'tickets' => $tickets,
            'status' => $status,
            'search' => $search,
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
            'ticket' => $ticket->load(['replier', 'attachments']),
        ]);
    }

    /**
     * Update the ticket status, store the admin reply, attachments and internal note.
     */
    public function update(
        UpdateSupportTicketRequest $request,
        SupportTicket $ticket,
        AuditLogger $audit,
    ): RedirectResponse {
        $validated = $request->validated();

        $attributes = [
            'status' => SupportTicketStatus::from($validated['status']),
        ];

        if ($request->has('internal_note')) {
            $note = trim((string) ($validated['internal_note'] ?? ''));
            $attributes['internal_note'] = $note !== '' ? $note : null;
        }

        $reply = trim((string) ($validated['reply'] ?? ''));
        $replyChanged = $reply !== '' && $reply !== (string) $ticket->reply;

        if ($replyChanged) {
            $attributes['reply'] = $reply;
            $attributes['replied_at'] = now();
            $attributes['replied_by'] = $request->user()->getKey();
        }

        $ticket->update($attributes);

        $newAttachments = $this->storeAttachments($request, $ticket);

        if (filled($ticket->reply) && filled($ticket->email) && ($replyChanged || $newAttachments > 0)) {
            Notification::route('mail', $ticket->email)->notify(
                new SupportTicketReplyNotification($ticket, $ticket->attachments()->get()->all()),
            );
        }

        $audit->record(null, $request->user(), 'support.ticket.updated', $ticket, [
            'status' => $ticket->status->value,
            'replied' => $replyChanged,
            'attachments_count' => $newAttachments,
            'subject' => $ticket->subject,
        ]);

        return redirect()
            ->route('admin.support-tickets.show', $ticket)
            ->with('status', 'تیکت پشتیبانی به‌روزرسانی شد.');
    }

    /**
     * Store the uploaded reply files of a support ticket and return their count.
     */
    private function storeAttachments(Request $request, SupportTicket $ticket): int
    {
        $count = 0;

        foreach ((array) $request->file('attachments', []) as $file) {
            $path = $file->store('support-tickets/'.$ticket->getKey(), 'local');

            if ($path === false) {
                continue;
            }

            SupportTicketAttachment::query()->create([
                'support_ticket_id' => $ticket->getKey(),
                'uploaded_by' => $request->user()->getKey(),
                'original_name' => $file->getClientOriginalName(),
                'path' => $path,
                'mime_type' => $file->getClientMimeType(),
                'size' => (int) $file->getSize(),
            ]);

            $count++;
        }

        return $count;
    }

    /**
     * Download one attachment of a support ticket.
     */
    public function downloadAttachment(SupportTicket $ticket, SupportTicketAttachment $attachment): StreamedResponse
    {
        abort_unless((int) $attachment->support_ticket_id === (int) $ticket->getKey(), 404);
        abort_unless(Storage::disk('local')->exists($attachment->path), 404);

        return Storage::disk('local')->download($attachment->path, $attachment->original_name);
    }

    /**
     * Download the filtered support ticket list as a CSV file.
     */
    public function export(Request $request): StreamedResponse
    {
        $status = SupportTicketStatus::tryFrom((string) $request->query('status', ''))?->value ?? '';
        $search = trim((string) $request->query('q', ''));

        $tickets = $this->filteredQuery($status, $search)->withCount('attachments')->latest()->get();
        $filename = 'support-tickets-'.now()->format('Y-m-d').'.csv';

        return response()->streamDownload(function () use ($tickets): void {
            $handle = fopen('php://output', 'w');

            if ($handle === false) {
                return;
            }

            fwrite($handle, "\xEF\xBB\xBF");
            fputcsv($handle, ['شماره', 'کد پیگیری', 'نام فرستنده', 'ایمیل', 'تلفن', 'موضوع', 'پیام', 'وضعیت', 'پاسخ', 'تاریخ پاسخ', 'تعداد پیوست', 'تاریخ ارسال'], ',', '"', '');

            foreach ($tickets as $ticket) {
                fputcsv($handle, [
                    $ticket->id,
                    $ticket->tracking_code ?? '',
                    $ticket->name,
                    $ticket->email ?? '',
                    $ticket->phone ?? '',
                    $ticket->subject,
                    $ticket->message,
                    $ticket->status->label(),
                    $ticket->reply ?? '',
                    $ticket->replied_at !== null ? JalaliDate::format($ticket->replied_at, '{Y}/{m}/{d} {H}:{i}') : '',
                    $ticket->attachments_count,
                    $ticket->created_at !== null ? JalaliDate::format($ticket->created_at, '{Y}/{m}/{d} {H}:{i}') : '',
                ], ',', '"', '');
            }

            fclose($handle);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    /**
     * @return Builder<SupportTicket>
     */
    private function filteredQuery(string $status, string $search): Builder
    {
        return SupportTicket::query()
            ->when($status !== '', fn ($query) => $query->where('status', $status))
            ->when($search !== '', fn ($query) => $query->where(function ($query) use ($search): void {
                $query->where('name', 'like', '%'.$search.'%')
                    ->orWhere('email', 'like', '%'.$search.'%')
                    ->orWhere('phone', 'like', '%'.$search.'%')
                    ->orWhere('subject', 'like', '%'.$search.'%')
                    ->orWhere('message', 'like', '%'.$search.'%')
                    ->orWhere('tracking_code', 'like', '%'.$search.'%');
            }));
    }
}
