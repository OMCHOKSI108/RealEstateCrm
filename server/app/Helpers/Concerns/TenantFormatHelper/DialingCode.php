<?php

namespace App\Helpers\Concerns\TenantFormatHelper;

trait DialingCode
{
    /**
     * Dialing code for a country, defaulting to the current tenant's country.
     * Returns null when the country is unknown, so callers can decline to guess.
     */
    public static function dialingCode(?string $country = null): ?string
    {
        $country = strtoupper($country ?? static::tenant()?->country ?? 'US');
        return static::$dialingCodes[$country] ?? null;
    }
}
