<?php

namespace App\Helpers\Concerns\TenantFormatHelper;

trait PostalCodeLabel
{
    /**
     * Get the "Zip/Postal Code" label based on country.
     */
    public static function postalCodeLabel(): string
    {
        $tenant = static::tenant();
        $country = $tenant->country ?? 'US';
        return match ($country) {
            'US' => 'Zip Code',
            'CA' => 'Postal Code',
            'GB', 'IE' => 'Postcode',
            'AU', 'NZ' => 'Postcode',
            'DE', 'AT', 'CH' => 'PLZ',
            'FR', 'BE' => 'Code Postal',
            'IT' => 'CAP',
            'ES' => 'Código Postal',
            'NL' => 'Postcode',
            'BR' => 'CEP',
            'IN' => 'PIN Code',
            'JP' => 'Postal Code',
            default => 'Postal Code',
        };
    }
}
