<?php

namespace App\Services;

class ZipTimezoneService extends \App\Core\BaseService
{
    use \App\Services\Concerns\ZipTimezoneService\Detect;
    /**
     * Map of US ZIP code prefixes (first 3 digits) to timezone.
     * This covers the major ranges. Falls back to America/New_York.
     */
    protected static array $zipTimezoneMap = \App\Support\Constants::ZIP_TIMEZONE_MAP;
}
