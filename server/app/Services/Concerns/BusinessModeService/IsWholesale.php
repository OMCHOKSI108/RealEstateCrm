<?php

namespace App\Services\Concerns\BusinessModeService;

trait IsWholesale
{
    /**
     * Check if the resolved tenant is in wholesale mode.
     */
    public static function isWholesale(?\App\Models\Tenant $tenant = null): bool
    {
        return self::mode($tenant) === \App\Support\Constants::ENUM_WHOLESALE;
    }
}
