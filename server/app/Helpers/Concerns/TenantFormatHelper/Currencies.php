<?php

namespace App\Helpers\Concerns\TenantFormatHelper;

trait Currencies
{
    /**
     * Get all supported currencies for the settings dropdown.
     */
    public static function currencies(): array
    {
        return \App\Support\Constants::DATA_MAPS['APP_HELPERS_CONCERNS_TENANTFORMATHELPER_CURRENCIES_CURRENCIES'];
    }
}
