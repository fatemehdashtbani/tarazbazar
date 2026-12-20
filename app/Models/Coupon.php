<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['code', 'percent', 'max_uses', 'used_count', 'expires_at', 'is_active'])]
class Coupon extends Model
{
    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'percent' => 'integer',
            'max_uses' => 'integer',
            'used_count' => 'integer',
            'expires_at' => 'datetime',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Determine whether the coupon can still be used.
     */
    public function isUsable(): bool
    {
        return $this->is_usable;
    }

    /**
     * Get whether the coupon can still be used as a view attribute.
     */
    public function getIsUsableAttribute(): bool
    {
        if (! $this->is_active) {
            return false;
        }

        if ($this->expires_at !== null && $this->expires_at->isPast()) {
            return false;
        }

        return $this->max_uses === null || $this->used_count < $this->max_uses;
    }

    /**
     * Get the Persian status label for the admin list.
     */
    public function isActiveLabel(): string
    {
        return match (true) {
            ! $this->is_active => 'غیرفعال',
            $this->expires_at !== null && $this->expires_at->isPast() => 'منقضی شده',
            $this->max_uses !== null && $this->used_count >= $this->max_uses => 'ظرفیت پر شده',
            default => 'فعال',
        };
    }
}
