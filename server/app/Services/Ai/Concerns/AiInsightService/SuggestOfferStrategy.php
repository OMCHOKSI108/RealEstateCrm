<?php

namespace App\Services\Ai\Concerns\AiInsightService;

trait SuggestOfferStrategy
{
    public function suggestOfferStrategy(\App\Models\Property $property): string
    {
        $property->load(\App\Support\Constants::ENUM_LEAD);
        $system = "You are a " . self::modeLabel() . " negotiation expert. Analyze the property data and provide: 1) Recommended offer price with justification, 2) Offer range (low/mid/high), 3) Key negotiation leverage points based on distress markers and condition, 4) Talking points for the seller conversation. Use bullet points. Output ONLY the analysis - no preamble.";
        return $this->provider->chat($system, $this->buildPropertyContext($property) . "\n\nProvide an offer strategy:", ['temperature' => 0.4]);
    }
}
