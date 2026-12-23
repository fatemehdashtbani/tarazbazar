<?php

namespace App\Notifications;

use App\Models\SupportTicket;
use App\Models\SupportTicketAttachment;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Storage;

class SupportTicketReplyNotification extends Notification
{
    /**
     * @param  array<int, SupportTicketAttachment>  $attachments
     */
    public function __construct(public SupportTicket $ticket, public array $attachments = []) {}

    /**
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $message = (new MailMessage)
            ->subject('پاسخ تیم پشتیبانی تراز بازار — '.$this->ticket->subject)
            ->view('emails.support-ticket-reply', [
                'ticket' => $this->ticket,
                'trackUrl' => route('support.track', ['code' => $this->ticket->tracking_code]),
            ]);

        foreach ($this->attachments as $attachment) {
            if (Storage::disk('local')->exists($attachment->path)) {
                $message->attachData(
                    Storage::disk('local')->get($attachment->path),
                    $attachment->original_name,
                    ['mime' => $attachment->mime_type ?? 'application/octet-stream'],
                );
            }
        }

        return $message;
    }
}
