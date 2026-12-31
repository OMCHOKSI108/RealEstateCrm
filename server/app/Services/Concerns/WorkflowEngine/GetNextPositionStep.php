<?php

namespace App\Services\Concerns\WorkflowEngine;

trait GetNextPositionStep
{
    /**
     * Get the next step by position order.
     */
    protected function getNextPositionStep(\App\Models\WorkflowStep $current, $allSteps): ?\App\Models\WorkflowStep
    {
        return $allSteps->where('position', '>', $current->position)->sortBy('position')->first();
    }
}
