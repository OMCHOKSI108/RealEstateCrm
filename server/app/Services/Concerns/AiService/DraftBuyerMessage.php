<?php

namespace App\Services\Concerns\AiService;

trait DraftBuyerMessage
{
    public function draftBuyerMessage(\App\Models\Deal $deal, \App\Models\Buyer $buyer): string
    {
        return $this->drafting()->draftBuyerMessage($deal, $buyer);
    }
}
