<?php

namespace App\Services\Concerns\AiService;

trait AssessBuyerRisk
{
    public function assessBuyerRisk(array $buyerData): string
    {
        return $this->insights()->assessBuyerRisk($buyerData);
    }
}
