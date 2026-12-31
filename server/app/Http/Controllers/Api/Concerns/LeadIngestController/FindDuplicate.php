<?php

namespace App\Http\Controllers\Api\Concerns\LeadIngestController;

trait FindDuplicate
{
    /**
     * Check for duplicate lead in the tenant.
     */
    private function findDuplicate(array $data, $tenant): ?\App\Models\Lead
    {
        if (!empty($data['phone'])) {
            $match = \App\Models\Lead::withoutGlobalScopes()->where('tenant_id', $tenant->id)->where('phone', $data['phone'])->first();
            if ($match) {
                return $match;
            }
        }
        if (!empty($data[\App\Support\Constants::ENUM_EMAIL])) {
            $match = \App\Models\Lead::withoutGlobalScopes()->where('tenant_id', $tenant->id)->where(\App\Support\Constants::ENUM_EMAIL, $data[\App\Support\Constants::ENUM_EMAIL])->first();
            if ($match) {
                return $match;
            }
        }
        return null;
    }
}
