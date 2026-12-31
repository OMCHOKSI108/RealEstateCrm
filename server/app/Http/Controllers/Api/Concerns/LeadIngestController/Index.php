<?php

namespace App\Http\Controllers\Api\Concerns\LeadIngestController;

trait Index
{
    /**
     * GET /api/v1/leads
     *
     * List leads for the tenant.
     */
    public function index(\Illuminate\Http\Request $request)
    {
        $tenant = $request->attributes->get('tenant');
        $query = \App\Models\Lead::withoutGlobalScopes()->where('tenant_id', $tenant->id)->with(\App\Support\Constants::ENUM_PROPERTY);
        if ($request->filled(\App\Support\Constants::ENUM_STATUS)) {
            $query->where(\App\Support\Constants::ENUM_STATUS, $request->status);
        }
        if ($request->filled('source')) {
            $query->where('lead_source', $request->source);
        }
        if ($request->filled('since')) {
            $query->where('created_at', '>=', $request->since);
        }
        $leads = $query->latest()->paginate($request->integer('per_page', 25));
        return response()->json($leads);
    }
}
