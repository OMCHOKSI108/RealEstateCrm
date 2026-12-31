<?php

namespace App\Helpers\Concerns\TenantFormatHelper;

trait LotSizeLabel
{
    /**
     * Get the lot size unit label.
     */
    public static function lotSizeLabel(): string
    {
        $tenant = static::tenant();
        $system = $tenant->measurement_system ?? \App\Support\Constants::ENUM_IMPERIAL;
        return $system === \App\Support\Constants::ENUM_METRIC ? 'Lot Size (hectares)' : 'Lot Size (acres)';
    }
}
