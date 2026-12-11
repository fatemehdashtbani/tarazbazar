<?php

namespace App\Notifications;

use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Notifications\Messages\MailMessage;

class ResetPasswordNotification extends ResetPassword
{
    /**
     * Build the mail representation of the notification.
     */
    public function toMail(mixed $notifiable): MailMessage
    {
        $url = $this->resetUrl($notifiable);

        return (new MailMessage)
            ->subject('بازیابی رمز عبور — تراز بازار')
            ->greeting('سلام '.$notifiable->name.'،')
            ->line('درخواست بازیابی رمز عبور برای حساب شما در تراز بازار ثبت شد.')
            ->action('تعیین رمز عبور جدید', $url)
            ->line('این لینک ۶۰ دقیقه معتبر است.')
            ->line('اگر شما این درخواست را نداده‌اید، این ایمیل را نادیده بگیرید.');
    }
}
