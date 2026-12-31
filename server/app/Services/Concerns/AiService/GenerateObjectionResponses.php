<?php

namespace App\Services\Concerns\AiService;

trait GenerateObjectionResponses
{
    public function generateObjectionResponses(\App\Models\Lead $lead, ?string $specificObjection = null): string
    {
        return $this->drafting()->generateObjectionResponses($lead, $specificObjection);
    }
}
