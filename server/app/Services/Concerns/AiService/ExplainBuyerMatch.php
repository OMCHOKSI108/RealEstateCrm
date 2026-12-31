<?php

namespace App\Services\Concerns\AiService;

trait ExplainBuyerMatch
{
    public function explainBuyerMatch(\App\Models\Deal $deal, \App\Models\Buyer $buyer, ?\App\Models\DealBuyerMatch $match = null): string
    {
        return $this->insights()->explainBuyerMatch($deal, $buyer, $match);
    }
}
