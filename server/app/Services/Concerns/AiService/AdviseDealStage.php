<?php

namespace App\Services\Concerns\AiService;

trait AdviseDealStage
{
    public function adviseDealStage(\App\Models\Deal $deal): string
    {
        return $this->insights()->adviseDealStage($deal);
    }
}
