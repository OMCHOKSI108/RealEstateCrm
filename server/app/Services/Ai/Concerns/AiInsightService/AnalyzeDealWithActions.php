<?php

namespace App\Services\Ai\Concerns\AiInsightService;

trait AnalyzeDealWithActions
{
    public function analyzeDealWithActions(\App\Models\Deal $deal): array
    {
        $deal->load(['lead.property', \App\Support\Constants::ENUM_AGENT, 'buyerMatches.buyer']);
        $property = $deal->lead?->property;
        $feeLabel = \App\Services\BusinessModeService::isRealEstate() ? 'Commission' : 'Assignment Fee';
        $feeValue = \App\Services\BusinessModeService::isRealEstate() ? $deal->total_commission ?? 0 : $deal->assignment_fee ?? 0;
        $dealInfo = "Deal: {$deal->title}\nStage: {$deal->stage}\n";
        $dealInfo .= "Contract Price: " . $this->fmt($deal->contract_price ?? 0) . "\n";
        $dealInfo .= "{$feeLabel}: " . $this->fmt($feeValue) . "\n";
        $dealInfo .= "Earnest Money: " . $this->fmt($deal->earnest_money ?? 0) . "\n";
        if ($deal->closing_date) {
            $dealInfo .= "Closing Date: {$deal->closing_date}\n";
        }
        if ($deal->due_diligence_end_date && !\App\Services\BusinessModeService::isRealEstate()) {
            $dealInfo .= "Due Diligence Ends: {$deal->due_diligence_end_date}\n";
        }
        $propertyInfo = '';
        if ($property) {
            $propertyInfo = "\nProperty: {$property->address}, {$property->city}, {$property->state} {$property->zip_code}\n";
            $propertyInfo .= "Type: {$property->property_type}, Condition: {$property->condition}\n";
            if ($property->after_repair_value && !\App\Services\BusinessModeService::isRealEstate()) {
                $propertyInfo .= "ARV: " . $this->fmt($property->after_repair_value) . "\n";
                $propertyInfo .= "Repair Estimate: " . $this->fmt($property->repair_estimate ?? 0) . "\n";
            }
            if (\App\Services\BusinessModeService::isRealEstate()) {
                if ($deal->mls_number) {
                    $propertyInfo .= "MLS#: {$deal->mls_number}\n";
                }
                if ($property->list_price) {
                    $propertyInfo .= "List Price: " . $this->fmt($property->list_price) . "\n";
                }
            }
            if (!\App\Services\BusinessModeService::isRealEstate()) {
                $propertyInfo .= "MAO: " . $this->fmt($property->maximum_allowable_offer ?? 0) . "\n";
                $markers = is_array($property->distress_markers) ? implode(', ', $property->distress_markers) : '';
                if ($markers) {
                    $propertyInfo .= "Distress Markers: {$markers}\n";
                }
            }
        }
        $matchInfo = '';
        if ($deal->buyerMatches->count()) {
            $buyerTerm = \App\Services\BusinessModeService::isRealEstate() ? 'Clients' : 'Buyers';
            $matchInfo = "\nMatched {$buyerTerm}: {$deal->buyerMatches->count()}\n";
            $topMatch = $deal->buyerMatches->sortByDesc('match_score')->first();
            $matchInfo .= "Top Match Score: {$topMatch->match_score}%\n";
        }
        $system = "You are a " . self::modeLabel() . " deal analyst. Focus on FINANCIAL ANALYSIS and RISK ASSESSMENT only. Do NOT recommend stage changes — that is handled by a separate Stage Advisor tool.\n\nProvide:\n1) **Risk Assessment** (high/medium/low with specific reasons)\n2) **Opportunity Score** (1-10 with justification)\n3) **Financial Analysis** (margins, ARV vs price, repair feasibility)\n4) **Key Concerns** (blockers, missing info, timeline risks)\n5) **Recommended Actions** (tasks to mitigate risks or capture opportunities)\n\nBe concise and actionable. Use bullet points.\n\nAfter your analysis, output a line containing only \"---ACTIONS---\" followed by a JSON array of recommended actions. Focus on tasks and notes — NOT stage changes. Each action is an object with: \"type\" (one of: create_task, add_note), \"label\" (short description), and type-specific fields:\n- create_task: \"title\" (task description), \"due_days\" (integer, days from now), \"priority\" (low/medium/high)\n- add_note: \"text\" (the note content)\nInclude 2-4 specific, actionable items. Example:\n---ACTIONS---\n[{\"type\":\"create_task\",\"label\":\"Schedule inspection\",\"title\":\"Schedule property inspection\",\"due_days\":3,\"priority\":\"high\"},{\"type\":\"create_task\",\"label\":\"Verify ARV comps\",\"title\":\"Pull comparable sales to verify ARV estimate\",\"due_days\":2,\"priority\":\"medium\"}]";
        $raw = $this->provider->chat($system, "{$dealInfo}{$propertyInfo}{$matchInfo}\n\nAnalyze this deal:", ['max_tokens' => 2000]);
        return self::parseActionsFromResponse($raw);
    }
}
