<?php

namespace App\Services\Concerns\ZipTimezoneService;

trait Detect
{
    /**
     * Detect timezone from a US zip code.
     * Returns null if zip code is invalid or not found.
     */
    public static function detect(?string $zipCode): ?string
    {
        if ($zipCode === null) {
            return null;
        }
        $cleanZip = trim($zipCode);
        if (strlen($cleanZip) < 3) {
            return null;
        }
        $prefix = substr($cleanZip, 0, 3);
        return self::$zipTimezoneMap[$prefix] ?? null;
    }
}
