<?php

namespace App\Services\Concerns\AiService;

trait GeneratePortalDescription
{
    public function generatePortalDescription(\App\Models\Property $property): string
    {
        return $this->insights()->generatePortalDescription($property);
    }
}
