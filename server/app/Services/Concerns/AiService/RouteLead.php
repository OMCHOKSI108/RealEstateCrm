<?php

namespace App\Services\Concerns\AiService;

trait RouteLead
{
    public function routeLead(\App\Models\Lead $lead, array $agentProfiles): ?int
    {
        return $this->insights()->routeLead($lead, $agentProfiles);
    }
}
