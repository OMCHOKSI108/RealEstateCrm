<?php

namespace App\Helpers\Concerns\TenantFormatHelper;

trait Date
{
    /**
     * Format a date using tenant's date format.
     */
    public static function date($date): string
    {
        if (!$date) {
            return '-';
        }
        $tenant = static::tenant();
        $format = $tenant->date_format ?? 'm/d/Y';
        if ($date instanceof \Carbon\Carbon || $date instanceof \DateTimeInterface) {
            return $date->format($format);
        }
        return \Carbon\Carbon::parse($date)->format($format);
    }
}
