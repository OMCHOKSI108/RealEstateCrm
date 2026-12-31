<?php

namespace App\Helpers\Concerns\TenantFormatHelper;

trait StateMaxLength
{
    /**
     * Get max length for the state/province field.
     */
    public static function stateMaxLength(): int
    {
        $tenant = static::tenant();
        $country = $tenant->country ?? 'US';
        return match ($country) {
            'US' => 2,
            'CA' => 2,
            'AU' => 3,
            default => 50,
        };
    }
}
