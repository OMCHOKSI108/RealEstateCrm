<?php

namespace App\Services\Ai\Concerns\AiInsightService;

trait ExplainBuyerMatch
{
    public function explainBuyerMatch(\App\Models\Deal $deal, \App\Models\Buyer $buyer, ?\App\Models\DealBuyerMatch $match = null): string
    {
        $deal->load('lead.property');
        $property = $deal->lead?->property;
        $context = "Deal: {$deal->title}\nContract Price: " . $this->fmt($deal->contract_price ?? 0) . "\n";
        if ($property) {
            $context .= "Property: {$property->full_address}\nType: {$property->property_type}\nCondition: " . ($property->condition ?? 'N/A') . "\n";
            if (!\App\Services\BusinessModeService::isRealEstate()) {
                $context .= "ARV: " . $this->fmt($property->after_repair_value ?? 0) . "\n";
            } elseif ($property->list_price) {
                $context .= "List Price: " . $this->fmt($property->list_price) . "\n";
            }
        }
        $buyerTerm = \App\Services\BusinessModeService::isRealEstate() ? 'Client' : 'Buyer';
        $context .= "\n{$buyerTerm}: {$buyer->first_name} {$buyer->last_name}\n";
        $context .= "Company: " . ($buyer->company ?? 'N/A') . "\n";
        $context .= "Max Price: " . $this->fmt($buyer->max_purchase_price ?? 0) . "\n";
        $preferences = [];
        if ($buyer->preferred_property_types) {
            $preferences[] = "Property types: " . implode(', ', (array) $buyer->preferred_property_types);
        }
        if ($buyer->preferred_zip_codes) {
            $preferences[] = "Zip codes: " . implode(', ', (array) $buyer->preferred_zip_codes);
        }
        if ($buyer->preferred_states) {
            $preferences[] = "States: " . implode(', ', (array) $buyer->preferred_states);
        }
        if ($preferences) {
            $context .= "Preferences: " . implode('; ', $preferences) . "\n";
        }
        if ($match) {
            $context .= "Match Score: {$match->match_score}%\n";
        }
        $expertRole = \App\Services\BusinessModeService::isRealEstate() ? 'buyer matching specialist' : 'disposition expert';
        $system = "You are a " . self::modeLabel() . " {$expertRole}. Explain why this buyer is a good match for this deal. Cover: 1) Matching criteria breakdown, 2) Why this deal fits their buying profile, 3) Suggested pitch angle for outreach, 4) Key selling points to emphasize. Be concise. Output ONLY the explanation - no preamble.";
        return $this->provider->chat($system, $context);
    }
}
