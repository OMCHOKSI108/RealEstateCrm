<?php

namespace App\Services\Concerns\BusinessModeService;

trait GetPropertyFields
{
    public static function getPropertyFields(?\App\Models\Tenant $tenant = null): array
    {
        if (self::isRealEstate($tenant)) {
            return [\App\Support\Constants::ENUM_LIST_PRICE, 'listing_status', 'listed_at', 'sold_at', 'sold_price', 'asking_price', 'bedrooms', 'bathrooms', 'square_footage', 'lot_size', 'year_built', 'property_type'];
        }
        return ['arv', 'asking_price', 'estimated_repair_cost', 'bedrooms', 'bathrooms', 'square_footage', 'lot_size', 'year_built', 'property_type', \App\Support\Constants::ENUM_CONDITION, 'distress_markers'];
    }
}
