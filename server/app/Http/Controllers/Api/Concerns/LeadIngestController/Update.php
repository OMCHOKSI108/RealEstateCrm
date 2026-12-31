<?php

namespace App\Http\Controllers\Api\Concerns\LeadIngestController;

trait Update
{
    /**
     * PUT /api/v1/leads/{id}
     */
    public function update(\Illuminate\Http\Request $request, int $id)
    {
        $tenant = $request->attributes->get('tenant');
        $lead = \App\Models\Lead::withoutGlobalScopes()->where('tenant_id', $tenant->id)->findOrFail($id);
        $validator = \Illuminate\Support\Facades\Validator::make($request->all(), ['first_name' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_STRING_MAX_255_ce922edf'], 'last_name' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_STRING_MAX_255_ce922edf'], 'phone' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_STRING_MAX_20_84e891bd'], \App\Support\Constants::ENUM_EMAIL => \App\Support\Constants::VALIDATION_RULES['NULLABLE_EMAIL_MAX_255_883521c1'], 'lead_source' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_STRING_MAX_100_6e98003c'], \App\Support\Constants::ENUM_STATUS => \App\Support\Constants::VALIDATION_RULES['NULLABLE_IN__2c10d592'] . implode(',', \App\Services\CustomFieldService::getValidSlugs('lead_status')), 'temperature' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_IN_HOT_WARM_COLD_aa2ee194'], \App\Support\Constants::ENUM_DO_NOT_CONTACT => \App\Support\Constants::VALIDATION_RULES['NULLABLE_BOOLEAN_b2af22e6'], \App\Support\Constants::ENUM_NOTES => \App\Support\Constants::VALIDATION_RULES['NULLABLE_STRING_MAX_5000_20142777']]);
        if ($validator->fails()) {
            return response()->json(['error' => 'Validation failed.', 'details' => $validator->errors()], 422);
        }
        $lead->update($validator->validated());
        return response()->json(['success' => true, \App\Support\Constants::ENUM_LEAD => $lead->fresh()->load(\App\Support\Constants::ENUM_PROPERTY)]);
    }
}
