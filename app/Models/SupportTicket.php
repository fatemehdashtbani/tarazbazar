<?php

namespace App\Models;

use App\Enums\SupportTicketStatus;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

#[Fillable(['tracking_code', 'name', 'email', 'phone', 'subject', 'message', 'status', 'reply', 'replied_at', 'replied_by', 'internal_note'])]
class SupportTicket extends Model
{
    /**
     * Bootstrap the model and its events.
     */
    protected static function booted(): void
    {
        static::creating(function (SupportTicket $ticket): void {
            if (blank($ticket->tracking_code)) {
                $ticket->tracking_code = static::generateTrackingCode();
            }
        });
    }

    /**
     * Build a unique public tracking code for a new ticket.
     */
    public static function generateTrackingCode(): string
    {
        do {
            $code = strtoupper(Str::random(8));
        } while (static::query()->where('tracking_code', $code)->exists());

        return $code;
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'status' => SupportTicketStatus::class,
            'replied_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function replier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'replied_by');
    }

    /**
     * @return HasMany<SupportTicketAttachment, $this>
     */
    public function attachments(): HasMany
    {
        return $this->hasMany(SupportTicketAttachment::class)->latest('id');
    }
}
