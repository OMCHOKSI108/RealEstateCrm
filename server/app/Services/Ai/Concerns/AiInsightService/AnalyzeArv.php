<?php

namespace App\Services\Ai\Concerns\AiInsightService;

trait AnalyzeArv
{
    // ── New Feature AI Methods ──────────────────────────────────
    /**
     * Analyze comparable sales and recommend offer price.
     */
    public function analyzeArv(\App\Models\Property $property, array $comps): string
    {
        $property->load(\App\Support\Constants::ENUM_LEAD);
        $context = $this->buildPropertyContext($property);
        $compsText = '';
        foreach ($comps as $i => $comp) {
            $adj = is_array($comp['adjustments'] ?? null) ? array_sum($comp['adjustments']) : 0;
            $compsText .= $i + 1 . ". {$comp['address']} — Sale: " . $this->fmt($comp['sale_price']) . ", Date: {$comp['sale_date']}, Adj: " . ($adj >= 0 ? '+' : '') . $this->fmt($adj) . ", Adj Price: " . $this->fmt($comp['adjusted_price'] ?? $comp['sale_price'] + $adj) . "\n";
            if (!empty($comp['sqft'])) {
                $compsText .= "   Sqft: {$comp['sqft']}";
            }
            if (!empty($comp['beds'])) {
                $compsText .= ", Beds: {$comp['beds']}";
            }
            if (!empty($comp['baths'])) {
                $compsText .= ", Baths: {$comp['baths']}";
            }
            if (!empty($comp['distance_miles'])) {
                $compsText .= ", Distance: {$comp['distance_miles']}mi";
            }
            if (!empty($comp[\App\Support\Constants::ENUM_CONDITION])) {
                $compsText .= ", Condition: {$comp[\App\Support\Constants::ENUM_CONDITION]}";
            }
            $compsText .= "\n";
        }
        $isRE = \App\Services\BusinessModeService::isRealEstate();
        $system = $isRE ? "You are a " . self::modeLabel() . " market analyst. Analyze the subject property against the comparable sales provided. Format your response EXACTLY as:\n\n**Comp Quality Assessment:**\n- Rate the overall quality of these comps (excellent/good/fair/poor) and explain why\n- Flag any outliers or comps that should be weighted differently\n\n**Market Value Recommendation:**\n- Recommended market value with reasoning (weighted average, median, or specific comp preference)\n- Confidence level (high/medium/low)\n\n**Suggested List Price:**\n- Recommended list price range (low/target/high)\n- Price per square foot comparison\n\n**Pricing Strategy:**\n- Recommended pricing approach and positioning\n- Key factors to highlight in listing\n\n**Market Considerations:**\n- bullet points\n\nUse actual dollar figures. Output ONLY the analysis." : "You are a " . self::modeLabel() . " investment analyst. Analyze the subject property against the comparable sales provided. Format your response EXACTLY as:\n\n**Comp Quality Assessment:**\n- Rate the overall quality of these comps (excellent/good/fair/poor) and explain why\n- Flag any outliers or comps that should be weighted differently\n\n**ARV Recommendation:**\n- Recommended ARV with reasoning (weighted average, median, or specific comp preference)\n- Confidence level (high/medium/low)\n\n**MAO Calculations:**\n- 70% Rule: (ARV × 0.70) − Repairs = MAO\n- 75% Rule: (ARV × 0.75) − Repairs = MAO\n- Show the actual math with numbers\n\n**Offer Strategy:**\n- Recommended offer range (low/target/max)\n- Key negotiation points based on comp data\n\n**Risk Factors:**\n- bullet points\n\nUse actual dollar figures. Output ONLY the analysis.";
        return $this->provider->chat($system, "{$context}\n\nComparable Sales ({$i} comps):\n{$compsText}\nAnalyze:", ['temperature' => 0.4, 'max_tokens' => 1500]);
    }
}
