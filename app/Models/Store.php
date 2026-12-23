<?php

namespace App\Models;

use App\Enums\StorePlan;
use App\Enums\StoreRole;
use App\Enums\StoreStatus;
use App\Support\ReservedStoreSlugs;
use Database\Factories\StoreFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

#[Fillable(['name', 'slug', 'plan', 'status', 'pro_expires_at', 'pro_expiry_warned_at'])]
class Store extends Model
{
    /** @use HasFactory<StoreFactory> */
    use HasFactory;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'plan' => StorePlan::class,
            'status' => StoreStatus::class,
            'pro_expires_at' => 'datetime',
            'pro_expiry_warned_at' => 'datetime',
        ];
    }

    /**
     * Bootstrap the model and its events.
     */
    protected static function booted(): void
    {
        static::creating(function (Store $store): void {
            if (blank($store->slug)) {
                $store->slug = $store->generateUniqueSlug($store->name);
            }
        });
    }

    /**
     * @return HasMany<User, $this>
     */
    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    /**
     * @return HasMany<StoreMembership, $this>
     */
    public function memberships(): HasMany
    {
        return $this->hasMany(StoreMembership::class);
    }

    /**
     * @return BelongsToMany<User, $this>
     */
    public function members(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'store_memberships')
            ->withPivot('role')
            ->withTimestamps();
    }

    /**
     * @return HasMany<StoreMembership, $this>
     */
    public function owners(): HasMany
    {
        return $this->memberships()->where('role', StoreRole::Owner->value);
    }

    /**
     * Get the membership of the given user in this store.
     */
    public function memberFor(User $user): ?StoreMembership
    {
        return $this->memberships()
            ->where('user_id', $user->getKey())
            ->first();
    }

    /**
     * @return HasMany<Product, $this>
     */
    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    /**
     * @return HasMany<Invoice, $this>
     */
    public function invoices(): HasMany
    {
        return $this->hasMany(Invoice::class);
    }

    /**
     * Build a URL friendly slug that is not taken yet.
     */
    private function generateUniqueSlug(string $name): string
    {
        $base = Str::slug($name) ?: 'store';
        $slug = $base;
        $suffix = 2;

        if (ReservedStoreSlugs::contains($slug)) {
            $slug = $base.'-'.$suffix++;
        }

        while (static::query()->where('slug', $slug)->exists()) {
            $slug = $base.'-'.$suffix++;
        }

        return $slug;
    }
}
