<?php

namespace App\Models;

use Database\Factories\TestimonialFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['author_name', 'author_title', 'body', 'rating', 'is_approved', 'rejected_at'])]
class Testimonial extends Model
{
    /** @use HasFactory<TestimonialFactory> */
    use HasFactory;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'rating' => 'integer',
            'is_approved' => 'boolean',
            'rejected_at' => 'datetime',
        ];
    }

    /**
     * Limit the query to testimonials that are approved for public display.
     *
     * @param  Builder<Testimonial>  $query
     * @return Builder<Testimonial>
     */
    public function scopeApproved(Builder $query): Builder
    {
        return $query->where('is_approved', true);
    }

    /**
     * Limit the query to testimonials that wait for a decision.
     *
     * @param  Builder<Testimonial>  $query
     * @return Builder<Testimonial>
     */
    public function scopePending(Builder $query): Builder
    {
        return $query->where('is_approved', false)->whereNull('rejected_at');
    }

    /**
     * Determine if the testimonial waits for moderation.
     */
    public function isPending(): bool
    {
        return ! $this->is_approved && $this->rejected_at === null;
    }

    /**
     * Get the Persian moderation status label.
     */
    public function statusLabel(): string
    {
        return match (true) {
            $this->is_approved => 'تایید شده',
            $this->rejected_at !== null => 'رد شده',
            default => 'در انتظار بررسی',
        };
    }
}
