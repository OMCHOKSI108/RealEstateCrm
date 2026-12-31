<?php

namespace App\Services\Concerns\AiService;

trait LeadBriefing
{
    public function leadBriefing(\App\Models\Lead $lead): string
    {
        return $this->insights()->leadBriefing($lead);
    }
}
