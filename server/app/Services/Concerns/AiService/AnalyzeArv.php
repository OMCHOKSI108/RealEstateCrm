<?php

namespace App\Services\Concerns\AiService;

trait AnalyzeArv
{
    public function analyzeArv(\App\Models\Property $property, array $comps): string
    {
        return $this->insights()->analyzeArv($property, $comps);
    }
}
