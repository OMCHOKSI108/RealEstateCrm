<?php

namespace App\Helpers\Concerns\TenantFormatHelper;

trait CurrencyCode
{
    /**
     * Get the currency code.
     */
    public static function currencyCode(): string
    {
        $tenant = static::tenant();
        return $tenant->currency ?? 'USD';
    }
}
