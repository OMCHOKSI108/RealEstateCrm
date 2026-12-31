<?php

namespace App\Http\Controllers\Concerns\LeadController;

trait Edit
{
    public function edit(\App\Models\Lead $lead)
    {
        $this->authorize(\App\Support\Constants::ENUM_UPDATE, $lead);
        $agents = $this->getAgents($lead);
        return view('leads.edit', compact(\App\Support\Constants::ENUM_LEAD, 'agents'));
    }
}
