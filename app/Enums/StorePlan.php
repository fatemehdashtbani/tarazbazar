<?php

namespace App\Enums;

enum StorePlan: string
{
    case Free = 'free';
    case Pro = 'pro';

    /**
     * Get the Persian label of the plan.
     */
    public function label(): string
    {
        return match ($this) {
            self::Free => 'رایگان',
            self::Pro => 'ویژه',
        };
    }
}
