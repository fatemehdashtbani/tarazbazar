<?php

namespace App\Enums;

enum SupportTicketStatus: string
{
    case Open = 'open';
    case InReview = 'in_review';
    case Closed = 'closed';

    /**
     * Get the Persian label of the ticket status.
     */
    public function label(): string
    {
        return match ($this) {
            self::Open => 'باز',
            self::InReview => 'در حال بررسی',
            self::Closed => 'بسته شده',
        };
    }
}
