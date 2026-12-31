<?php

namespace App\Services\Ai\Concerns\AiDraftingService;

trait DraftBuyerMessage
{
    public function draftBuyerMessage(\App\Models\Deal $deal, \App\Models\Buyer $buyer): string
    {
        $deal->load(['lead.property']);
        $property = $deal->lead?->property;
        $dealInfo = "Deal: {$deal->title}\n";
        $dealInfo .= "Contract Price: " . $this->fmt($deal->contract_price ?? 0) . "\n";
        $dealInfo .= "Assignment Fee: " . $this->fmt($deal->assignment_fee ?? 0) . "\n";
        $propertyInfo = '';
        if ($property) {
            $propertyInfo = "Property: {$property->address}, {$property->city}, {$property->state} {$property->zip_code}\n";
            $propertyInfo .= "Type: " . str_replace('_', ' ', $property->property_type ?? \App\Support\Constants::ENUM_UNKNOWN) . "\n";
            $propertyInfo .= "Bedrooms: " . ($property->bedrooms ?? 'N/A') . ", Bathrooms: " . ($property->bathrooms ?? 'N/A') . "\n";
            $propertyInfo .= "Sq Ft: " . ($property->square_footage ?? 'N/A') . "\n";
            $propertyInfo .= "ARV: " . $this->fmt($property->after_repair_value ?? 0) . "\n";
            $propertyInfo .= "Repair Estimate: " . $this->fmt($property->repair_estimate ?? 0) . "\n";
            $propertyInfo .= "Condition: " . ($property->condition ?? 'N/A') . "\n";
        }
        $buyerInfo = "Buyer: {$buyer->first_name} {$buyer->last_name}\n";
        $buyerInfo .= "Company: " . ($buyer->company ?? 'N/A') . "\n";
        $buyerInfo .= "Max Price: " . $this->fmt($buyer->max_purchase_price ?? 0) . "\n";
        $system = "You are a " . self::modeLabel() . " disposition agent. Draft a professional buyer outreach email about a deal opportunity. Highlight property details that match the buyer's criteria. Be direct, include key numbers, and create urgency without being pushy. Keep it under 200 words. NEVER use placeholder brackets like [Your Name] or [Company] - the sender's real name and company are provided. Output ONLY the email body - no introductions, no \"Here's...\", no commentary.";
        $prompt = $this->buildCallerContext() . "\n{$dealInfo}\n{$propertyInfo}\n{$buyerInfo}\n\nDraft the buyer outreach email:";
        return $this->provider->chat($system, $prompt);
    }
}
