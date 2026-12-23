<?php

namespace App\Notifications;

use App\Models\Store;
use App\Support\JalaliDate;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ProExpiryWarningNotification extends Notification
{
    public function __construct(public Store $store) {}

    /**
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $expiresText = $this->store->pro_expires_at !== null
            ? JalaliDate::format($this->store->pro_expires_at, '{Y}/{m}/{d}')
            : '—';

        return (new MailMessage)
            ->subject('اشتراک Pro فروشگاه شما به‌زودی تمام می‌شود')
            ->view('emails.pro-expiry-warning', [
                'storeName' => $this->store->name,
                'expiresText' => $expiresText,
                'upgradeUrl' => route('seller.upgrade.index'),
            ]);
    }
}
