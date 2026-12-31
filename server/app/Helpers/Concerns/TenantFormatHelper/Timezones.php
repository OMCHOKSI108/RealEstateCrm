<?php

namespace App\Helpers\Concerns\TenantFormatHelper;

trait Timezones
{
    /**
     * Get common timezones grouped by region.
     */
    public static function timezones(): array
    {
        return \App\Support\Constants::DATA_MAPS['APP_HELPERS_CONCERNS_TENANTFORMATHELPER_TIMEZONES_TIMEZONES'];
    }
}
