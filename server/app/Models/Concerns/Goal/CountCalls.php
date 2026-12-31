<?php

namespace App\Models\Concerns\Goal;

trait CountCalls
{
    /**
     * Count activities of type 'call' within date range.
     */
    private function countCalls($start, $end): float
    {
        $query = \App\Models\Activity::where(\App\Support\Constants::ENUM_TYPE, \App\Support\Constants::ENUM_CALL)->whereBetween('logged_at', [$start->startOfDay(), $end->endOfDay()]);
        if ($this->user_id) {
            $query->where('agent_id', $this->user_id);
        }
        return (float) $query->count();
    }
}
