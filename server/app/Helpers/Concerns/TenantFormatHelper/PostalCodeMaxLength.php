<?php

namespace App\Helpers\Concerns\TenantFormatHelper;

trait PostalCodeMaxLength
{
    /**
     * Get max length for postal code field.
     */
    public static function postalCodeMaxLength(): int
    {
        $tenant = static::tenant();
        $country = $tenant->country ?? 'US';
        return match ($country) {
            'US' => 10,
            'CA' => 7,
            'GB' => 8,
            default => 20,
        };
    }
}
