<?php

namespace App\Helpers\Concerns\TenantFormatHelper;

trait IsUS
{
    /**
     * Whether this tenant is US-based (for TCPA-specific features).
     */
    public static function isUS(): bool
    {
        $tenant = static::tenant();
        return ($tenant->country ?? 'US') === 'US';
    }
}
