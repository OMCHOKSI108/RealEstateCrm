<?php

namespace App\Services\Ai\Concerns\AiInsightService;

trait DealBriefing
{
    public function dealBriefing(\App\Models\Deal $deal): string
    {
        $deal->load(['lead.property', 'lead.activities', \App\Support\Constants::ENUM_AGENT, 'buyerMatches.buyer', 'activities']);
        $daysInStage = $deal->stage_changed_at ? (int) now()->diffInDays($deal->stage_changed_at, true) : null;
        $lastDealActivity = $deal->activities->sortByDesc('logged_at')->first();
        $daysSinceActivity = $lastDealActivity && $lastDealActivity->logged_at ? (int) now()->diffInDays($lastDealActivity->logged_at) : null;
        $lastLeadContact = $deal->lead?->activities?->sortByDesc('logged_at')->first();
        $daysSinceLeadContact = $lastLeadContact && $lastLeadContact->logged_at ? (int) now()->diffInDays($lastLeadContact->logged_at) : null;
        $feeLabel = \App\Services\BusinessModeService::isRealEstate() ? 'Commission' : 'Fee';
        $feeValue = \App\Services\BusinessModeService::isRealEstate() ? $deal->total_commission ?? 0 : $deal->assignment_fee ?? 0;
        $data = "Deal: {$deal->title} | Stage: {$deal->stage}";
        if ($daysInStage !== null) {
            $data .= " ({$daysInStage}d in stage)";
        }
        $data .= "\n";
        $data .= "Contract: " . $this->fmt($deal->contract_price ?? 0) . " | {$feeLabel}: " . $this->fmt($feeValue) . "\n";
        if ($deal->closing_date) {
            $daysToClose = (int) now()->diffInDays($deal->closing_date, false);
            $data .= "Closing: {$deal->closing_date->format('M d, Y')} (" . ($daysToClose >= 0 ? "{$daysToClose}d away" : abs($daysToClose) . "d OVERDUE") . ")\n";
        }
        if ($deal->due_diligence_end_date && !\App\Services\BusinessModeService::isRealEstate()) {
            $dd = (int) now()->diffInDays($deal->due_diligence_end_date, false);
            $data .= "DD deadline: " . ($dd >= 0 ? "{$dd}d remaining" : abs($dd) . "d PAST") . "\n";
        }
        $data .= "Lead: " . ($deal->lead ? $deal->lead->full_name . " (" . ($deal->lead->temperature ?? '?') . ")" : "None") . "\n";
        $data .= "Last lead contact: " . ($daysSinceLeadContact !== null ? "{$daysSinceLeadContact}d ago" : "Never") . "\n";
        $data .= "Last deal activity: " . ($daysSinceActivity !== null ? "{$daysSinceActivity}d ago" : "None") . "\n";
        $buyerTerm = \App\Services\BusinessModeService::isRealEstate() ? 'clients' : \App\Support\Constants::ENUM_BUYERS;
        $data .= "Matched {$buyerTerm}: {$deal->buyerMatches->count()}";
        if ($deal->buyerMatches->count()) {
            $data .= " | Best: {$deal->buyerMatches->max('match_score')}%";
            $interested = $deal->buyerMatches->where(\App\Support\Constants::ENUM_STATUS, \App\Support\Constants::ENUM_INTERESTED)->count();
            if ($interested) {
                $data .= " | {$interested} interested";
            }
        }
        $data .= "\n";
        if ($deal->lead?->property) {
            $p = $deal->lead->property;
            if (\App\Services\BusinessModeService::isRealEstate()) {
                $data .= "Property: {$p->address}" . ($p->list_price ? " | List Price: " . $this->fmt($p->list_price) : "") . "\n";
            } else {
                $data .= "Property: {$p->address} | ARV: " . $this->fmt($p->after_repair_value ?? 0) . " | Repairs: " . $this->fmt($p->repair_estimate ?? 0) . "\n";
            }
        }
        $buyerTermLower = \App\Services\BusinessModeService::isRealEstate() ? 'client' : \App\Support\Constants::ENUM_BUYER;
        $ddTerm = \App\Services\BusinessModeService::isRealEstate() ? 'contingency deadlines' : 'DD expiring';
        $system = "You are a " . self::modeLabel() . " CRM assistant. Given the deal data below, write a 2-3 sentence briefing that helps the user understand the deal status AT A GLANCE. Mention: stage progress, any urgency (closing deadline, {$ddTerm}, stale contact), {$buyerTermLower} pipeline status, and one specific next action. Be direct and concise. No bullet points, no headers — just a short paragraph. Output ONLY the briefing.";
        return $this->provider->chat($system, $data, ['temperature' => 0.3, 'max_tokens' => 1024]);
    }
}
