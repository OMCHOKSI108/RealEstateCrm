<?php

namespace App\Services\Concerns\AiService;

trait SuggestOfferStrategy
{
    public function suggestOfferStrategy(\App\Models\Property $property): string
    {
        return $this->insights()->suggestOfferStrategy($property);
    }
}
