<?php

namespace App\Helpers\Concerns\TenantFormatHelper;

trait Area
{
    /**
     * Format area (square footage / square meters).
     */
    public static function area(float|int|null $value): string
    {
        if (!$value) {
            return '-';
        }
        $tenant = static::tenant();
        $system = $tenant->measurement_system ?? \App\Support\Constants::ENUM_IMPERIAL;
        if ($system === \App\Support\Constants::ENUM_METRIC) {
            return number_format($value) . ' m²';
        }
        return number_format($value) . ' sq ft';
    }
}
