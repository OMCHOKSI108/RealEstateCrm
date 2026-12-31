<?php

namespace App\Http\Controllers\Concerns\LeadController;

trait GetAgents
{
    /**
     * Users selectable in the "Assigned Agent" dropdown.
     *
     * Pass the lead being edited so its current owner stays selectable even
     * after being deactivated - otherwise saving the form would silently
     * reassign the lead to somebody else.
     */
    private function getAgents(?\App\Models\Lead $lead = null)
    {
        $user = auth()->user();
        if ($user->isAgent()) {
            return collect([$user]);
        }
        $agents = \App\Models\User::assignable($user->tenant)->where('is_active', true)->orderBy('name')->get();
        if ($lead?->agent_id && !$agents->contains('id', $lead->agent_id)) {
            $current = \App\Models\User::where('tenant_id', $user->tenant_id)->find($lead->agent_id);
            if ($current) {
                $agents = $agents->push($current)->sortBy('name')->values();
            }
        }
        return $agents;
    }
}
