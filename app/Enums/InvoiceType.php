<?php

namespace App\Enums;

enum InvoiceType: string
{
    case Buy = 'buy';
    case Sell = 'sell';

    /**
     * Get the Persian label of the invoice type.
     */
    public function label(): string
    {
        return match ($this) {
            self::Buy => 'خرید',
            self::Sell => 'فروش',
        };
    }
}
