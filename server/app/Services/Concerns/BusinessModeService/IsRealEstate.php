<?php

namespace App\Services\Concerns\BusinessModeService;

trait IsRealEstate
{
    /**
     * Check if the resolved tenant is in real estate mode.
     */
    public static function isRealEstate(?\App\Models\Tenant $tenant = null): bool
    {
        return self::mode($tenant) === \App\Support\Constants::ENUM_REALESTATE;
    }
}
