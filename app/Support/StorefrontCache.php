<?php

namespace App\Support;

use Illuminate\Support\Facades\Cache;

final class StorefrontCache
{
    public const ACTIVE_CATEGORIES = 'storefront:active-categories:v1';
    public const FEATURED_PRODUCTS = 'storefront:featured-products:v1';
    public const HERO_BACKGROUND = 'storefront:hero-background:v1';

    public static function forgetProducts(): void
    {
        Cache::forget(self::FEATURED_PRODUCTS);
    }

    public static function forgetCategories(): void
    {
        Cache::forget(self::ACTIVE_CATEGORIES);
    }

    public static function forgetHeroBackground(): void
    {
        Cache::forget(self::HERO_BACKGROUND);
    }
}
