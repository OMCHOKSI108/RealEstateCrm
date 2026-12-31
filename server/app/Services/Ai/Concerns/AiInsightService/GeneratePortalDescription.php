<?php

namespace App\Services\Ai\Concerns\AiInsightService;

trait GeneratePortalDescription
{
    /**
     * Generate a marketing description for a property (buyer portal).
     */
    public function generatePortalDescription(\App\Models\Property $property): string
    {
        $property->load(\App\Support\Constants::ENUM_LEAD);
        $context = "Property: {$property->full_address}\n";
        $context .= "Type: " . str_replace('_', ' ', $property->property_type ?? 'residential') . "\n";
        $context .= "Bedrooms: " . ($property->bedrooms ?? 'N/A') . ", Bathrooms: " . ($property->bathrooms ?? 'N/A') . "\n";
        $context .= "Sq Ft: " . ($property->square_footage ? number_format($property->square_footage) : 'N/A') . "\n";
        $context .= "Year Built: " . ($property->year_built ?? 'N/A') . "\n";
        $context .= "Lot Size: " . ($property->lot_size ?? 'N/A') . "\n";
        $isRE = \App\Services\BusinessModeService::isRealEstate();
        if ($isRE) {
            if ($property->list_price) {
                $context .= "List Price: " . $this->fmt($property->list_price) . "\n";
            }
        } else {
            $context .= "ARV: " . $this->fmt($property->after_repair_value ?? 0) . "\n";
            $context .= "Repair Estimate: " . $this->fmt($property->repair_estimate ?? 0) . "\n";
        }
        $context .= "Asking Price: " . $this->fmt($property->asking_price ?? 0) . "\n";
        $context .= "Condition: " . ($property->condition ?? 'N/A') . "\n";
        if (!$isRE) {
            $markers = is_array($property->distress_markers) ? implode(', ', $property->distress_markers) : '';
            if ($markers) {
                $context .= "Distress Markers: {$markers}\n";
            }
        }
        $system = $isRE ? "You are a real estate marketing copywriter for a brokerage's client portal. Write a compelling 2-3 paragraph property description for a buyer audience. Highlight:\n- Key property features and amenities\n- Location and neighborhood appeal\n- Value proposition at the listed price\n- Lifestyle benefits\n\nTone: professional, appealing to homebuyers. Mention specific numbers from the data. Do NOT include seller information or internal notes. Output ONLY the description — no headers, no preamble." : "You are a real estate marketing copywriter for a wholesaling company's buyer portal. Write a compelling 2-3 paragraph investment opportunity description for a cash buyer audience. Highlight:\n- Investment potential (ARV, potential profit)\n- Property features\n- Renovation opportunity\n- Area/location appeal\n\nTone: professional, investor-focused (not consumer MLS listing style). Mention specific numbers from the data. Do NOT include seller information or internal notes. Output ONLY the description — no headers, no preamble.";
        return $this->provider->chat($system, $context . "\nWrite the buyer portal description:", ['temperature' => 0.6, 'max_tokens' => 500]);
    }
}
