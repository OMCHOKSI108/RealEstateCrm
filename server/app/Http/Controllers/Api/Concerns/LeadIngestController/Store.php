<?php

namespace App\Http\Controllers\Api\Concerns\LeadIngestController;

trait Store
{
    /**
     * POST /api/v1/leads
     *
     * Ingest a lead from an external source.
     * Authenticated via the X-API-Key header.
     */
    public function store(\Illuminate\Http\Request $request)
    {
        $tenant = $request->attributes->get('tenant');
        $validator = \Illuminate\Support\Facades\Validator::make($request->all(), [
            // Lead fields
            'first_name' => \App\Support\Constants::VALIDATION_RULES['REQUIRED_STRING_MAX_255_ba32e1bf'],
            'last_name' => \App\Support\Constants::VALIDATION_RULES['REQUIRED_STRING_MAX_255_ba32e1bf'],
            'phone' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_STRING_MAX_20_84e891bd'],
            \App\Support\Constants::ENUM_EMAIL => \App\Support\Constants::VALIDATION_RULES['NULLABLE_EMAIL_MAX_255_883521c1'],
            'source' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_STRING_MAX_100_6e98003c'],
            \App\Support\Constants::ENUM_NOTES => \App\Support\Constants::VALIDATION_RULES['NULLABLE_STRING_MAX_5000_20142777'],
            // Optional property fields
            'property_address' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_STRING_MAX_255_ce922edf'],
            'property_city' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_STRING_MAX_100_6e98003c'],
            'property_state' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_STRING_MAX_2_4c4a4dc8'],
            'property_zip' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_STRING_MAX_10_75c85ea3'],
            'property_type' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_STRING_MAX_100_6e98003c'],
            // Tracking
            'utm_source' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_STRING_MAX_100_6e98003c'],
            'utm_medium' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_STRING_MAX_100_6e98003c'],
            'utm_campaign' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_STRING_MAX_100_6e98003c'],
            'external_id' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_STRING_MAX_255_ce922edf'],
        ]);
        if ($validator->fails()) {
            return response()->json(['error' => 'Validation failed.', 'details' => $validator->errors()], 422);
        }
        $data = $validator->validated();
        // Resolve lead source: explicit source > utm_source > 'api'
        $leadSource = $this->resolveLeadSource($data, $tenant);
        // Check for duplicate (same phone or email within tenant)
        $existing = $this->findDuplicate($data, $tenant);
        if ($existing) {
            return response()->json(['success' => true, 'duplicate' => true, 'message' => 'Lead already exists.', 'lead_id' => $existing->id], 200);
        }
        // Create the lead
        $lead = \App\Models\Lead::withoutGlobalScopes()->create(['tenant_id' => $tenant->id, 'first_name' => $data['first_name'], 'last_name' => $data['last_name'], 'phone' => $data['phone'] ?? null, \App\Support\Constants::ENUM_EMAIL => $data[\App\Support\Constants::ENUM_EMAIL] ?? null, 'lead_source' => $leadSource, \App\Support\Constants::ENUM_STATUS => \App\Support\Constants::ENUM_NEW, 'temperature' => \App\Support\Constants::ENUM_WARM, \App\Support\Constants::ENUM_NOTES => $this->buildNotes($data)]);
        // Auto-detect timezone from property zip
        $zip = $data['property_zip'] ?? null;
        if ($zip) {
            $timezone = \App\Services\ZipTimezoneService::detect($zip);
            if ($timezone) {
                $lead->update(['timezone' => $timezone]);
            }
        }
        // Create property if address provided
        $property = null;
        if (!empty($data['property_address'])) {
            $propData = ['tenant_id' => $tenant->id, 'lead_id' => $lead->id, 'address' => $data['property_address'], 'city' => $data['property_city'] ?? null, 'state' => $data['property_state'] ?? null, 'zip_code' => $data['property_zip'] ?? null, 'property_type' => $this->resolvePropertyType($data['property_type'] ?? null, $tenant)];
            $propData = \App\Services\AddressNormalizationService::normalizeAll($propData);
            $property = \App\Models\Property::create($propData);
        }
        // AI auto-qualify temperature (queued)
        if ($tenant->ai_enabled) {
            \App\Jobs\AutoQualifyLead::dispatch($lead, $tenant);
        }
        // Auto-distribute to an agent
        try {
            app(\App\Services\LeadDistributionService::class)->distribute($lead, $tenant);
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::warning('Lead distribution failed', ['lead_id' => $lead->id, 'error' => $e->getMessage()]);
        }
        // Calculate initial motivation score
        try {
            app(\App\Services\MotivationScoreService::class)->recalculate($lead);
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::warning('Motivation score calculation failed', ['lead_id' => $lead->id, 'error' => $e->getMessage()]);
        }
        // Notify assigned agent
        $lead->refresh();
        if ($lead->agent_id && $tenant->wantsNotification(\App\Support\Constants::ENUM_LEAD_ASSIGNED)) {
            $lead->load(\App\Support\Constants::ENUM_AGENT);
            $lead->agent->notify(new \App\Notifications\LeadAssigned($lead, $tenant));
        }
        \App\Models\AuditLog::log('lead.created_via_api', $lead);
        \App\Services\WebhookService::dispatch('lead.created', ['lead_id' => $lead->id, 'first_name' => $lead->first_name, 'last_name' => $lead->last_name, \App\Support\Constants::ENUM_EMAIL => $lead->email, 'phone' => $lead->phone, 'source' => $leadSource, \App\Support\Constants::ENUM_STATUS => \App\Support\Constants::ENUM_NEW], $tenant->id);
        return response()->json(['success' => true, 'lead_id' => $lead->id, 'source' => $leadSource, 'property_id' => $property?->id], 201);
    }
}
