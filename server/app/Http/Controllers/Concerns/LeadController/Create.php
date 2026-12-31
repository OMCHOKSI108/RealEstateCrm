<?php

namespace App\Http\Controllers\Concerns\LeadController;

trait Create
{
    public function create()
    {
        $this->authorize('create', \App\Models\Lead::class);
        $agents = $this->getAgents();
        return view('leads.create', compact('agents'));
    }
}
