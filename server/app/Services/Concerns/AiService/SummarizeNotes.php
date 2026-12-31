<?php

namespace App\Services\Concerns\AiService;

trait SummarizeNotes
{
    public function summarizeNotes(\App\Models\Lead $lead): string
    {
        return $this->insights()->summarizeNotes($lead);
    }
}
