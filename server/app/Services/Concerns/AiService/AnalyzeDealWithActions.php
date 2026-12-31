<?php

namespace App\Services\Concerns\AiService;

trait AnalyzeDealWithActions
{
    public function analyzeDealWithActions(\App\Models\Deal $deal): array
    {
        return $this->insights()->analyzeDealWithActions($deal);
    }
}
