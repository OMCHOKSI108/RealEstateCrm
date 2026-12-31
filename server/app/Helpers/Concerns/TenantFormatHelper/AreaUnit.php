<?php

namespace App\Helpers\Concerns\TenantFormatHelper;

trait AreaUnit
{
    /**
     * Get the area unit label.
     */
    public static function areaUnit(): string
    {
        $tenant = static::tenant();
        $system = $tenant->measurement_system ?? \App\Support\Constants::ENUM_IMPERIAL;
        return $system === \App\Support\Constants::ENUM_METRIC ? 'm²' : 'sq ft';
    }
}
