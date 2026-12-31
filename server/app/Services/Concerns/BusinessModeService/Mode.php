<?php

namespace App\Services\Concerns\BusinessModeService;

trait Mode
{
    /**
     * Get the business mode string for the tenant.
     */
    public static function mode(?\App\Models\Tenant $tenant = null): string
    {
        if (static::$modeOverride !== null && $tenant === null) {
            return static::$modeOverride;
        }
        $tenant = self::resolveTenant($tenant);
        return $tenant?->business_mode ?? \App\Support\Constants::ENUM_WHOLESALE;
    }
}
