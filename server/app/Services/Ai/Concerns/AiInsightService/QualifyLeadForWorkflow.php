<?php

namespace App\Services\Ai\Concerns\AiInsightService;

trait QualifyLeadForWorkflow
{
    /**
     * AI lead qualification for workflow automation.
     * Returns temperature and reasoning.
     */
    public function qualifyLeadForWorkflow(\App\Models\Lead $lead): array
    {
        return $this->qualifyLead($lead);
    }
}
