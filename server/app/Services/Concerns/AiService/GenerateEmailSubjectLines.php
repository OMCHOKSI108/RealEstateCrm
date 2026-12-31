<?php

namespace App\Services\Concerns\AiService;

trait GenerateEmailSubjectLines
{
    public function generateEmailSubjectLines(\App\Models\Lead $lead, string $emailBody): array
    {
        return $this->drafting()->generateEmailSubjectLines($lead, $emailBody);
    }
}
