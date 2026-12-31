<?php

namespace App\Models\Concerns\Goal;

trait CountActivities
{
    /**
     * Count all activities within date range.
     */
    private function countActivities($start, $end): float
    {
        $query = \App\Models\Activity::whereBetween('logged_at', [$start->startOfDay(), $end->endOfDay()]);
        if ($this->user_id) {
            $query->where('agent_id', $this->user_id);
        }
        return (float) $query->count();
    }
}
