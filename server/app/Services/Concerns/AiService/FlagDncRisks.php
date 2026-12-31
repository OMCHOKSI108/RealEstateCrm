<?php

namespace App\Services\Concerns\AiService;

trait FlagDncRisks
{
    public function flagDncRisks(\App\Models\Lead $lead): array
    {
        return $this->insights()->flagDncRisks($lead);
    }
}
