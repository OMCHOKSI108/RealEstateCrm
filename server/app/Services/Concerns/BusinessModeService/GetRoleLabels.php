<?php

namespace App\Services\Concerns\BusinessModeService;

trait GetRoleLabels
{
    public static function getRoleLabels(?\App\Models\Tenant $tenant = null): array
    {
        if (self::isRealEstate($tenant)) {
            return [\App\Support\Constants::ENUM_ADMIN => __('Admin'), \App\Support\Constants::ENUM_LISTING_AGENT => __('Listing Agent'), \App\Support\Constants::ENUM_BUYERS_AGENT => __('Buyers Agent'), \App\Support\Constants::ENUM_AGENT => __('Agent')];
        }
        return [\App\Support\Constants::ENUM_ADMIN => __('Admin'), \App\Support\Constants::ENUM_ACQUISITION_AGENT => __('Acquisition Agent'), \App\Support\Constants::ENUM_DISPOSITION_AGENT => __('Disposition Agent'), \App\Support\Constants::ENUM_FIELD_SCOUT => __('Field Scout'), \App\Support\Constants::ENUM_AGENT => __('Agent')];
    }
}
