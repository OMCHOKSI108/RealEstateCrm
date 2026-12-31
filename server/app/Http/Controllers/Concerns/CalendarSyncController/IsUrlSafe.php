<?php

namespace App\Http\Controllers\Concerns\CalendarSyncController;

trait IsUrlSafe
{
    /**
     * Check whether a URL is safe to fetch (not targeting private/internal networks).
     */
    protected function isUrlSafe(string $url): bool
    {
        $parsed = parse_url($url);
        if (!$parsed || empty($parsed['scheme']) || empty($parsed['host'])) {
            return false;
        }
        // Only allow http and https schemes
        if (!in_array(strtolower($parsed['scheme']), ['http', 'https'], true)) {
            return false;
        }
        $host = strtolower($parsed['host']);
        // Reject localhost hostnames
        if (in_array($host, ['localhost', '127.0.0.1', '::1', '[::1]', '0.0.0.0'], true)) {
            return false;
        }
        // Reject .local and .internal hostnames
        if (str_ends_with($host, '.local') || str_ends_with($host, '.localhost') || str_ends_with($host, '.internal')) {
            return false;
        }
        // Resolve hostname to IP and check for private/reserved ranges
        $ip = gethostbyname($host);
        // gethostbyname returns the hostname unchanged on failure; also reject that
        if ($ip === $host && !filter_var($host, FILTER_VALIDATE_IP)) {
            return false;
        }
        // Check the resolved IP against private and reserved ranges
        $filteredIp = filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE);
        if ($filteredIp === false) {
            return false;
        }
        return true;
    }
}
