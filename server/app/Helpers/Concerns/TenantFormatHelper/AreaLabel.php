<?php

namespace App\Helpers\Concerns\TenantFormatHelper;

trait AreaLabel
{
    /**
     * Get the area field label.
     */
    public static function areaLabel(): string
    {
        $tenant = static::tenant();
        $system = $tenant->measurement_system ?? \App\Support\Constants::ENUM_IMPERIAL;
        return $system === \App\Support\Constants::ENUM_METRIC ? 'Area (m²)' : 'Square Footage';
    }
}
