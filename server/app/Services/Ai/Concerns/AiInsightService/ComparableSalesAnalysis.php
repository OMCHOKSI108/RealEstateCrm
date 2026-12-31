<?php

namespace App\Services\Ai\Concerns\AiInsightService;

trait ComparableSalesAnalysis
{
    public function comparableSalesAnalysis(\App\Models\Property $property): string
    {
        $property->load(\App\Support\Constants::ENUM_LEAD);
        $context = $this->buildPropertyContext($property);
        $isRE = \App\Services\BusinessModeService::isRealEstate();
        $system = $isRE ? "You are a real estate market analyst specializing in comparative market analysis (CMA). Based on the property data provided, deliver a comprehensive pricing analysis. Format your response EXACTLY as:\n\n**Market Position Assessment:** (assess where this property sits in the local market based on features and condition)\n\n**Suggested List Price Range:** (low/target/high with reasoning based on comparable data)\n\n**Price Per Square Foot Analysis:** (compare to area averages if data available)\n\n**Pricing Strategy:** (2-3 sentences on recommended approach — competitive, aspirational, or value-based)\n\n**Market Considerations:**\n- bullet points of factors affecting pricing\n\nUse actual dollar figures from the data. Output ONLY the analysis - no introductions or preamble." : "You are a real estate investment analyst specializing in wholesale deal evaluation. Based on the property data provided, deliver a comprehensive analysis. Format your response EXACTLY as:\n\n**ARV Confidence Assessment:** (assess confidence in the provided ARV based on property details)\n\n**Estimated Repair Range:** (low/mid/high repair cost estimates based on condition and distress markers)\n\n**Suggested MAO (70% Rule):** (calculate: ARV x 0.70 - Repair Estimate, explain the math)\n\n**Investment Thesis:** (2-3 sentences on whether this is a good wholesale deal and why)\n\n**Risk Factors:**\n- bullet points of investment risks\n\nUse actual dollar figures from the data. Output ONLY the analysis - no introductions or preamble.";
        return $this->provider->chat($system, $context . "\n\nProvide the comparable sales analysis:", ['temperature' => 0.4, 'max_tokens' => 1200]);
    }
}
