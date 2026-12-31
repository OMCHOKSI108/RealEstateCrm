<?php

namespace App\Http\Controllers\Api\Concerns\LeadIngestController;

trait ResolvePropertyType
{
    /**
     * Resolve property type slug.
     */
    private function resolvePropertyType(?string $type, $tenant): ?string
    {
        if (!$type) {
            return null;
        }
        $slug = str_replace(' ', '_', strtolower(trim($type)));
        $valid = \App\Services\CustomFieldService::getValidSlugs('property_type', $tenant);
        return in_array($slug, $valid) ? $slug : null;
    }
}
