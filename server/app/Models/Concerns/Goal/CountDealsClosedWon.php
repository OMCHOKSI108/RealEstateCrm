<?php

namespace App\Models\Concerns\Goal;

trait CountDealsClosedWon
{
    /**
     * Count deals with stage = closed_won within date range.
     */
    private function countDealsClosedWon($start, $end): float
    {
        $query = \App\Models\Deal::where('stage', \App\Support\Constants::ENUM_CLOSED_WON)->whereBetween('updated_at', [$start->startOfDay(), $end->endOfDay()]);
        if ($this->user_id) {
            $query->where('agent_id', $this->user_id);
        }
        return (float) $query->count();
    }
}
