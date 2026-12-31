<?php

namespace App\Services\Concerns\BusinessModeService;

trait GetFieldTypes
{
    // ─── Custom Field Types Visibility ───────────────────────
    public static function getFieldTypes(?\App\Models\Tenant $tenant = null): array
    {
        $types = ['lead_status' => __('Lead Statuses'), 'property_type' => __('Property Types'), 'property_condition' => __('Property Conditions'), 'activity_type' => __('Activity Types'), 'lead_source' => __('Lead Sources')];
        // Only wholesale mode shows distress markers
        if (self::isWholesale($tenant)) {
            $types['distress_markers'] = __('Distress Markers');
        }
        return $types;
    }
}
