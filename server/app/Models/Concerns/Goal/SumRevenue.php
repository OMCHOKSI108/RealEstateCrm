<?php

namespace App\Models\Concerns\Goal;

trait SumRevenue
{
    /**
     * Sum assignment fees from closed_won deals within date range.
     */
    private function sumRevenue($start, $end): float
    {
        $query = \App\Models\Deal::where('stage', \App\Support\Constants::ENUM_CLOSED_WON)->whereBetween('updated_at', [$start->startOfDay(), $end->endOfDay()]);
        if ($this->user_id) {
            $query->where('agent_id', $this->user_id);
        }
        return (float) $query->sum(\App\Services\BusinessModeService::getDashboardKpiConfig()['fee_column']);
    }
}
