<?php

namespace App\Helpers\Concerns\TenantFormatHelper;

trait ComplianceLawName
{
    /**
     * Get the compliance law name based on country.
     */
    public static function complianceLawName(): string
    {
        $tenant = static::tenant();
        $country = $tenant->country ?? 'US';
        return match ($country) {
            'US' => 'TCPA',
            'CA' => 'CASL',
            'GB', 'IE' => 'PECR/GDPR',
            'AU' => 'Spam Act',
            'NZ' => 'Unsolicited Electronic Messages Act',
            default => 'GDPR',
        };
    }
}
