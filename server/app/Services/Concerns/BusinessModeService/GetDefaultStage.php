<?php

namespace App\Services\Concerns\BusinessModeService;

trait GetDefaultStage
{
    public static function getDefaultStage(?\App\Models\Tenant $tenant = null): string
    {
        return self::isRealEstate($tenant) ? \App\Support\Constants::ENUM_LEAD : \App\Support\Constants::ENUM_PROSPECTING;
    }
}
