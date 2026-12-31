<?php

namespace App\Services\Concerns\AiService;

trait GenerateBuyerCriteria
{
    public function generateBuyerCriteria(array $data): string
    {
        return $this->drafting()->generateBuyerCriteria($data);
    }
}
