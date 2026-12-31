<?php

namespace App\Http\Controllers\Concerns\LeadController;

trait Claim
{
    public function claim(\App\Models\Lead $lead)
    {
        $this->authorize('claim', $lead);
        // Only works for shark_tank or hybrid distribution
        $tenant = auth()->user()->tenant;
        if (!in_array($tenant->distribution_method, [\App\Support\Constants::ENUM_SHARK_TANK, \App\Support\Constants::ENUM_HYBRID])) {
            return response()->json(['error' => __('Claiming not enabled')], 422);
        }
        // Database-level locking to prevent race conditions
        $claimed = \Illuminate\Support\Facades\DB::transaction(function () use ($lead) {
            $locked = \App\Models\Lead::where('id', $lead->id)->whereNull('agent_id')->lockForUpdate()->first();
            if (!$locked) {
                return false;
            }
            $locked->update(['agent_id' => auth()->id()]);
            \App\Models\LeadClaim::create(['tenant_id' => auth()->user()->tenant_id, 'lead_id' => $lead->id, 'agent_id' => auth()->id(), 'claimed' => true]);
            return true;
        });
        if ($claimed) {
            return response()->json(['success' => true, 'message' => __('Lead claimed successfully.')]);
        }
        return response()->json(['error' => __('Lead already claimed.')], 409);
    }
}
