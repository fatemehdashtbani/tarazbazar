<?php

namespace App\Support;

/**
 * URL segments that a store slug must not use (SRS URL-005).
 */
class ReservedStoreSlugs
{
    /**
     * @var array<int, string>
     */
    private const SLUGS = [
        'about',
        'admin',
        'api',
        'assets',
        'build',
        'cart',
        'checkout',
        'dashboard',
        'favicon',
        'features',
        'forgot-password',
        'health',
        'home',
        'images',
        'login',
        'logout',
        'orders',
        'pages',
        'register',
        'reset-password',
        'seller',
        'storage',
        'storefront',
        'up',
    ];

    /**
     * Check if the given slug is reserved.
     */
    public static function contains(string $slug): bool
    {
        return in_array(mb_strtolower($slug), self::SLUGS, true);
    }

    /**
     * Get every reserved slug.
     *
     * @return array<int, string>
     */
    public static function all(): array
    {
        return self::SLUGS;
    }
}
