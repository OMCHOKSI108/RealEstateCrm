<?php

namespace App\Services\Concerns\AiService;

trait QualifyLeadForWorkflow
{
    public function qualifyLeadForWorkflow(\App\Models\Lead $lead): array
    {
        return $this->insights()->qualifyLeadForWorkflow($lead);
    }
}
