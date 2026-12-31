<?php

namespace App\Services\Concerns\AiService;

trait ComparableSalesAnalysis
{
    public function comparableSalesAnalysis(\App\Models\Property $property): string
    {
        return $this->insights()->comparableSalesAnalysis($property);
    }
}
