<?php

namespace App\Services\Concerns\BusinessModeService;

trait GetCustomFieldDefaults
{
    // ─── Custom Field Defaults ───────────────────────────────
    public static function getCustomFieldDefaults(string $fieldType, ?\App\Models\Tenant $tenant = null): array
    {
        $isRealEstate = self::isRealEstate($tenant);
        return match ($fieldType) {
            'lead_status' => $isRealEstate ? self::REALESTATE_LEAD_STATUSES : self::WHOLESALE_LEAD_STATUSES,
            'distress_markers' => $isRealEstate ? [] : self::WHOLESALE_DISTRESS_MARKERS,
            'lead_source' => $isRealEstate ? self::REALESTATE_LEAD_SOURCES : self::WHOLESALE_LEAD_SOURCES,
            // These are shared between modes
            'property_type' => [\App\Support\Constants::ENUM_SINGLE_FAMILY => 'Single Family', \App\Support\Constants::ENUM_MULTI_FAMILY => 'Multi Family', 'condo' => 'Condo', 'townhouse' => 'Townhouse', \App\Support\Constants::ENUM_COMMERCIAL => 'Commercial', \App\Support\Constants::ENUM_LAND => 'Land', \App\Support\Constants::ENUM_OTHER => 'Other'],
            'property_condition' => [\App\Support\Constants::ENUM_EXCELLENT => 'Excellent', \App\Support\Constants::ENUM_GOOD => 'Good', \App\Support\Constants::ENUM_FAIR => 'Fair', \App\Support\Constants::ENUM_POOR => 'Poor', \App\Support\Constants::ENUM_DISTRESSED => 'Distressed'],
            'activity_type' => [\App\Support\Constants::ENUM_CALL => 'Call', \App\Support\Constants::ENUM_SMS => 'SMS', \App\Support\Constants::ENUM_EMAIL => 'Email', \App\Support\Constants::ENUM_VOICEMAIL => 'Voicemail', \App\Support\Constants::ENUM_DIRECT_MAIL => 'Direct Mail', \App\Support\Constants::ENUM_NOTE => 'Note', \App\Support\Constants::ENUM_MEETING => 'Meeting'],
            'contact_type' => self::isRealEstate($tenant) ? [\App\Support\Constants::ENUM_SELLER_LEAD => __('Seller Lead'), \App\Support\Constants::ENUM_BUYER_LEAD => __('Buyer Lead'), \App\Support\Constants::ENUM_ACTIVE_CLIENT => __('Active Client'), \App\Support\Constants::ENUM_PAST_CLIENT => __('Past Client')] : [],
            default => [],
        };
    }
}
