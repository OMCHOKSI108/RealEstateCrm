<?php

namespace App\Models\Concerns\Goal;

trait GetPaceStatus
{
    /**
     * Determine pace status: 'ahead', 'on_track', or 'behind'.
     */
    public function getPaceStatus(): string
    {
        $totalDays = $this->start_date->diffInDays($this->end_date);
        if ($totalDays <= 0) {
            return 'on_track';
        }
        $daysElapsed = $this->start_date->diffInDays(now()->startOfDay());
        $daysElapsed = max(0, min($daysElapsed, $totalDays));
        $timeElapsedPct = $daysElapsed / $totalDays * 100;
        $progressPct = $this->getProgressPercentage();
        $difference = $progressPct - $timeElapsedPct;
        if ($difference >= 10) {
            return 'ahead';
        } elseif ($difference >= -10) {
            return 'on_track';
        } else {
            return 'behind';
        }
    }
}
