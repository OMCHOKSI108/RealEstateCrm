<?php

namespace App\Helpers\Concerns\TenantFormatHelper;

trait JsLocale
{
    /**
     * Get the JS locale string for toLocaleString() calls.
     */
    public static function jsLocale(): string
    {
        $tenant = static::tenant();
        $country = $tenant->country ?? 'US';
        return static::$countryLocaleMap[$country] ?? 'en-US';
    }
}
