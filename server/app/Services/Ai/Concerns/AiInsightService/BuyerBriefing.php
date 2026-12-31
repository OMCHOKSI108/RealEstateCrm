<?php

namespace App\Services\Ai\Concerns\AiInsightService;

trait BuyerBriefing
{
    public function buyerBriefing(\App\Models\Buyer $buyer): string
    {
        $buyer->load(['dealMatches.deal', 'transactions']);
        $activeMatches = $buyer->dealMatches->filter(fn($m) => $m->deal && !in_array($m->deal->stage, [\App\Support\Constants::ENUM_CLOSED_WON, \App\Support\Constants::ENUM_CLOSED_LOST]));
        $interestedCount = $buyer->dealMatches->where(\App\Support\Constants::ENUM_STATUS, \App\Support\Constants::ENUM_INTERESTED)->count();
        $buyerTerm = \App\Services\BusinessModeService::isRealEstate() ? 'Client' : 'Buyer';
        $data = "{$buyerTerm}: {$buyer->full_name}" . ($buyer->company ? " ({$buyer->company})" : "") . "\n";
        $data .= "Max price: " . $this->fmt($buyer->max_purchase_price ?? 0) . " | Score: " . ($buyer->buyer_score ?? 0) . "/100\n";
        $data .= "Deals closed: " . ($buyer->total_deals_closed ?? 0) . " | Transactions: {$buyer->transactions->count()}\n";
        $data .= "POF: " . ($buyer->pof_verified ? "Verified" : "Not verified") . "\n";
        $data .= "Active matches: {$activeMatches->count()} | Interested in: {$interestedCount}\n";
        if ($activeMatches->count()) {
            $data .= "Deals: " . $activeMatches->take(\App\Support\Constants::QUERY_LIMITS['TAKE_3'])->map(fn($m) => ($m->deal->title ?? 'Deal#' . $m->deal_id) . " ({$m->match_score}%)")->implode(', ') . "\n";
        }
        if ($buyer->preferred_property_types) {
            $data .= "Prefers: " . implode(', ', (array) $buyer->preferred_property_types) . "\n";
        }
        if ($buyer->preferred_states) {
            $data .= "States: " . implode(', ', (array) $buyer->preferred_states) . "\n";
        }
        $lastContact = $buyer->dealMatches->whereNotNull('notified_at')->sortByDesc('notified_at')->first();
        $data .= "Last notified: " . ($lastContact ? $lastContact->notified_at->diffForHumans() : "Never") . "\n";
        $buyerTermLower = \App\Services\BusinessModeService::isRealEstate() ? 'client' : \App\Support\Constants::ENUM_BUYER;
        $system = "You are a " . self::modeLabel() . " CRM assistant. Given the {$buyerTermLower} profile data below, write a 2-3 sentence briefing that helps the user assess this {$buyerTermLower} AT A GLANCE. Mention: reliability (score, POF, track record), current deal activity, and whether to prioritize them for new deals. Be direct and concise. No bullet points, no headers — just a short paragraph. Output ONLY the briefing.";
        return $this->provider->chat($system, $data, ['temperature' => 0.3, 'max_tokens' => 1024]);
    }
}
