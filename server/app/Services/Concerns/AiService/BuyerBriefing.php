<?php

namespace App\Services\Concerns\AiService;

trait BuyerBriefing
{
    public function buyerBriefing(\App\Models\Buyer $buyer): string
    {
        return $this->insights()->buyerBriefing($buyer);
    }
}
