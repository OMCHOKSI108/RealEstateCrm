<?php

namespace App\Services\Concerns\AiService;

trait AdviseDealStageWithActions
{
    public function adviseDealStageWithActions(\App\Models\Deal $deal): array
    {
        return $this->insights()->adviseDealStageWithActions($deal);
    }
}
