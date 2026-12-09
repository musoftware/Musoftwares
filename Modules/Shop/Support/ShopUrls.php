<?php

namespace Modules\Shop\Support;

use Illuminate\Support\Facades\Route;

/**
 * Generates host-aware URLs for Dokkana so the dedicated subdomain uses clean root paths
 * while legacy /store requests continue working seamlessly.
 */
class ShopUrls
{
    public static function domain(): string
    {
        return (string) config('shop.domain', 'dokkana.musoftwares.com');
    }

    public static function isSubdomain(): bool
    {
        return app()->bound('request') && request()->getHost() === self::domain();
    }

    public static function to(string $name, mixed $parameters = []): string
    {
        $prefix = self::isSubdomain() && Route::has('dokkana.'.$name) ? 'dokkana.' : 'shop.';

        return route($prefix.$name, $parameters);
    }

    /** Always returns the clean URL on the dedicated Dokkana subdomain. */
    public static function dokkana(string $name, mixed $parameters = []): string
    {
        if (Route::has('dokkana.'.$name)) {
            return route('dokkana.'.$name, $parameters);
        }

        return route('shop.'.$name, $parameters);
    }
}
