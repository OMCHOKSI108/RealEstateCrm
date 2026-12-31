<?php

namespace App\Services\Concerns\AiService;

trait AnalyzeDeal
{
    public function analyzeDeal(\App\Models\Deal $deal): string
    {
        return $this->insights()->analyzeDeal($deal);
    }
}
