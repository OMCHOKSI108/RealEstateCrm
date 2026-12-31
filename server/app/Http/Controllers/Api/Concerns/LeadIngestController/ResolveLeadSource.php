<?php

namespace App\Http\Controllers\Api\Concerns\LeadIngestController;

trait ResolveLeadSource
{
    /**
     * Resolve lead source from request data.
     */
    private function resolveLeadSource(array $data, $tenant): string
    {
        // Explicit source parameter
        if (!empty($data['source'])) {
            $slug = str_replace(' ', '_', strtolower(trim($data['source'])));
            $valid = \App\Services\CustomFieldService::getValidSlugs('lead_source', $tenant);
            if (in_array($slug, $valid)) {
                return $slug;
            }
            // If not a recognized slug, still use it (will be stored as-is)
            return $slug;
        }
        // Fall back to utm_source
        if (!empty($data['utm_source'])) {
            $mapping = ['google' => \App\Support\Constants::ENUM_PPC, 'facebook' => \App\Support\Constants::ENUM_PPC, 'fb' => \App\Support\Constants::ENUM_PPC, 'bing' => \App\Support\Constants::ENUM_PPC, \App\Support\Constants::ENUM_EMAIL => \App\Support\Constants::ENUM_DIRECT_MAIL, \App\Support\Constants::ENUM_SMS => \App\Support\Constants::ENUM_COLD_CALL, \App\Support\Constants::ENUM_REFERRAL => \App\Support\Constants::ENUM_REFERRAL];
            $utm = strtolower($data['utm_source']);
            return $mapping[$utm] ?? \App\Support\Constants::ENUM_WEBSITE;
        }
        return \App\Support\Constants::ENUM_API;
    }
}
