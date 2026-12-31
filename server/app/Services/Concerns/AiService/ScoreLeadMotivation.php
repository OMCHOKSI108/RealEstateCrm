<?php

namespace App\Services\Concerns\AiService;

trait ScoreLeadMotivation
{
    public function scoreLeadMotivation(\App\Models\Lead $lead): array
    {
        return $this->insights()->scoreLeadMotivation($lead);
    }
}
