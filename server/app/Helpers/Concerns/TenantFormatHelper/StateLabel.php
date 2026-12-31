<?php

namespace App\Helpers\Concerns\TenantFormatHelper;

trait StateLabel
{
    /**
     * Get the "State/Province/County" label based on country.
     */
    public static function stateLabel(): string
    {
        $tenant = static::tenant();
        $country = $tenant->country ?? 'US';
        return match ($country) {
            'US' => 'State',
            'CA' => 'Province',
            'GB', 'IE' => 'County',
            'AU' => 'State',
            'NZ' => 'Region',
            'DE', 'AT' => 'Bundesland',
            'FR' => 'Région',
            'IT' => 'Provincia',
            'ES' => 'Provincia',
            'NL' => 'Provincie',
            'BR' => 'Estado',
            'MX' => 'Estado',
            'IN' => 'State',
            'JP' => 'Prefecture',
            'ZA' => 'Province',
            default => 'State / Province',
        };
    }
}
