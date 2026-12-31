<?php

namespace App\Models\Concerns\Goal;

trait GetProgressPercentage
{
    /**
     * Get progress as a percentage (capped at 100).
     */
    public function getProgressPercentage(): float
    {
        if ($this->target_value <= 0) {
            return 0;
        }
        $percentage = $this->getCurrentValue() / (float) $this->target_value * 100;
        return min($percentage, 100);
    }
}
