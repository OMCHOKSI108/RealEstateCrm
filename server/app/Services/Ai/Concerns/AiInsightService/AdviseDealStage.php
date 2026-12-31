<?php

namespace App\Services\Ai\Concerns\AiInsightService;

trait AdviseDealStage
{
    public function adviseDealStage(\App\Models\Deal $deal): string
    {
        $result = $this->adviseDealStageWithActions($deal);
        return $result[\App\Support\Constants::ENUM_TEXT];
    }
}
