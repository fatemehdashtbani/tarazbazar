<?php

namespace App\Enums;

enum InvoiceType: string
{
    case Buy = 'buy';
    case Sell = 'sell';
}
