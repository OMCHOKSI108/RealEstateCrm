<?php

namespace App\Services\Concerns\AiService;

trait LeadSummary
{
    public function leadSummary(\App\Models\Lead $lead): string
    {
        return $this->insights()->leadSummary($lead);
    }
}
