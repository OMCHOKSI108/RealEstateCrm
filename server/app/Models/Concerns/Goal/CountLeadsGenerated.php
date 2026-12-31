<?php

namespace App\Models\Concerns\Goal;

trait CountLeadsGenerated
{
    /**
     * Count leads created within date range.
     */
    private function countLeadsGenerated($start, $end): float
    {
        $query = \App\Models\Lead::whereBetween('created_at', [$start->startOfDay(), $end->endOfDay()]);
        if ($this->user_id) {
            $query->where('agent_id', $this->user_id);
        }
        return (float) $query->count();
    }
}
