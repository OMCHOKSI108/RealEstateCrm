<?php

namespace App\Models\Concerns\Goal;

trait GetCurrentValue
{
    /**
     * Calculate the current value for this goal's metric within the date range.
     */
    public function getCurrentValue(): float
    {
        $start = $this->start_date;
        $end = $this->end_date;
        return match ($this->metric) {
            \App\Support\Constants::ENUM_DEALS_CLOSED => $this->countDealsClosedWon($start, $end),
            \App\Support\Constants::ENUM_REVENUE_EARNED => $this->sumRevenue($start, $end),
            \App\Support\Constants::ENUM_LEADS_GENERATED => $this->countLeadsGenerated($start, $end),
            \App\Support\Constants::ENUM_ACTIVITIES_LOGGED => $this->countActivities($start, $end),
            \App\Support\Constants::ENUM_CALLS_MADE => $this->countCalls($start, $end),
            \App\Support\Constants::ENUM_OFFERS_SENT => $this->countOffersSent($start, $end),
            default => 0,
        };
    }
}
