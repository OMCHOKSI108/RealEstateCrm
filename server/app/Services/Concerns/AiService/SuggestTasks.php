<?php

namespace App\Services\Concerns\AiService;

trait SuggestTasks
{
    public function suggestTasks(\App\Models\Lead $lead): array
    {
        return $this->insights()->suggestTasks($lead);
    }
}
