<?php

namespace App\Services\Concerns\AiService;

trait DraftFollowUp
{
    public function draftFollowUp(\App\Models\Lead $lead, string $messageType = \App\Support\Constants::ENUM_SMS): string
    {
        return $this->drafting()->draftFollowUp($lead, $messageType);
    }
}
