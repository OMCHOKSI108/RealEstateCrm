<?php

namespace App\Helpers\Concerns\TenantFormatHelper;

trait Countries
{
    public static function countries(): array
    {
        return \App\Support\Constants::DATA_MAPS['APP_HELPERS_CONCERNS_TENANTFORMATHELPER_COUNTRIES_COUNTRIES'];
    }
}
