<?php

namespace App\Helpers\Concerns\TenantFormatHelper;

trait Currency
{
    /**
     * Format a monetary value with the tenant's currency symbol.
     */
    public static function currency(float|int|null $amount, int $decimals = 2): string
    {
        $tenant = static::tenant();
        $code = $tenant->currency ?? 'USD';
        $symbol = static::$currencySymbols[$code] ?? $code;
        if (in_array($code, static::$zeroDecimalCurrencies)) {
            $decimals = 0;
        }
        if ($code === 'INR') {
            $value = number_format(abs($amount ?? 0), $decimals, '.', '');
            [$whole, $fraction] = array_pad(explode('.', $value, 2), 2, null);
            if (strlen($whole) > 3) {
                $whole = preg_replace('/\B(?=(\d{2})+(?!\d))/', ',', substr($whole, 0, -3)) . ',' . substr($whole, -3);
            }
            return $symbol . (($amount ?? 0) < 0 ? '-' : '') . $whole . ($fraction !== null ? '.' . $fraction : '');
        }
        return $symbol . number_format($amount ?? 0, $decimals);
    }
}
