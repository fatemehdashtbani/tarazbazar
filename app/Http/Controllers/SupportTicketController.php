<?php

namespace App\Http\Controllers;

use App\Enums\SupportTicketStatus;
use App\Http\Requests\Storefront\StoreSupportTicketRequest;
use App\Models\SupportTicket;
use App\Models\SupportTicketAttachment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SupportTicketController extends Controller
{
    /**
     * Store a support message sent from the public support page.
     */
    public function store(StoreSupportTicketRequest $request): RedirectResponse
    {
        $ticket = SupportTicket::query()->create([
            'name' => $request->string('name')->trim()->value(),
            'email' => mb_strtolower($request->string('email')->trim()->value()),
            'phone' => $request->string('phone')->trim()->value(),
            'subject' => $request->string('subject')->trim()->value(),
            'message' => $request->string('message')->trim()->value(),
            'status' => SupportTicketStatus::Open,
        ]);

        return redirect()
            ->route('support')
            ->with('status', 'پیام شما ثبت شد. تیم پشتیبانی به زودی پاسخ می‌دهد.')
            ->with('tracking_code', $ticket->tracking_code);
    }

    /**
     * Show the status and admin reply for a ticket by its tracking code.
     */
    public function track(Request $request): View
    {
        $code = strtoupper(trim((string) $request->query('code', '')));
        $ticket = null;

        if ($code !== '') {
            $ticket = SupportTicket::query()
                ->with('attachments')
                ->where('tracking_code', $code)
                ->first();
        }

        return view('support-track', [
            'code' => $code,
            'ticket' => $ticket,
        ]);
    }

    /**
     * Download a reply attachment by the ticket tracking code.
     */
    public function downloadAttachment(Request $request, SupportTicketAttachment $attachment): StreamedResponse
    {
        $code = strtoupper(trim((string) $request->query('code', '')));
        $attachment->loadMissing('ticket');
        $ticket = $attachment->ticket;

        abort_if($ticket === null || $code === '' || ! hash_equals((string) $ticket->tracking_code, $code), 404);
        abort_unless(Storage::disk('local')->exists($attachment->path), 404);

        return Storage::disk('local')->download($attachment->path, $attachment->original_name);
    }
}
