<?php

namespace App\Helpers\Concerns\TenantFormatHelper;

trait LotSize
{
    /**
     * Format lot size (acres / hectares).
     */
    public static function lotSize(float|int|null $value): string
    {
        if (!$value) {
            return '-';
        }
        $tenant = static::tenant();
        $system = $tenant->measurement_system ?? \App\Support\Constants::ENUM_IMPERIAL;
        if ($system === \App\Support\Constants::ENUM_METRIC) {
            return number_format($value, 2) . ' ha';
        }
        return number_format($value, 2) . ' acres';
    }
}
