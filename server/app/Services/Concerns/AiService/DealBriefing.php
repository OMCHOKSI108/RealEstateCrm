<?php

namespace App\Services\Concerns\AiService;

trait DealBriefing
{
    public function dealBriefing(\App\Models\Deal $deal): string
    {
        return $this->insights()->dealBriefing($deal);
    }
}
