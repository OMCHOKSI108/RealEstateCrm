<?php

namespace App\Services\Concerns\AiService;

trait GeneratePropertyDescription
{
    public function generatePropertyDescription(\App\Models\Property $property): string
    {
        return $this->drafting()->generatePropertyDescription($property);
    }
}
