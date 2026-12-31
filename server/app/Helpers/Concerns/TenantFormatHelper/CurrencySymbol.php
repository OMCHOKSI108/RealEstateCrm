<?php

namespace App\Helpers\Concerns\TenantFormatHelper;

trait CurrencySymbol
{
    /**
     * Get just the currency symbol.
     */
    public static function currencySymbol(): string
    {
        $tenant = static::tenant();
        $code = $tenant->currency ?? 'USD';
        return static::$currencySymbols[$code] ?? $code;
    }
}
