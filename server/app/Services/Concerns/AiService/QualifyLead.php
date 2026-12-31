<?php

namespace App\Services\Concerns\AiService;

trait QualifyLead
{
    public function qualifyLead(\App\Models\Lead $lead, ?string $listType = null): array
    {
        return $this->insights()->qualifyLead($lead, $listType);
    }
}
