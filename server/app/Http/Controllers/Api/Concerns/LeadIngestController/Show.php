<?php

namespace App\Http\Controllers\Api\Concerns\LeadIngestController;

trait Show
{
    /**
     * GET /api/v1/leads/{id}
     */
    public function show(\Illuminate\Http\Request $request, int $id)
    {
        $tenant = $request->attributes->get('tenant');
        $lead = \App\Models\Lead::withoutGlobalScopes()->where('tenant_id', $tenant->id)->with(\App\Support\Constants::ENUM_PROPERTY)->findOrFail($id);
        return response()->json($lead);
    }
}
