<?php

namespace App\Services\Ai\Concerns\AiInsightService;

trait AnalyzeDeal
{
    public function analyzeDeal(\App\Models\Deal $deal): string
    {
        $result = $this->analyzeDealWithActions($deal);
        return $result[\App\Support\Constants::ENUM_TEXT];
    }
}
