<?php

namespace App\Services\Concerns\AiService;

trait DraftSequenceStep
{
    public function draftSequenceStep(string $sequenceName, int $stepNumber, int $totalSteps, string $actionType, int $delayDays, ?string $previousStepSummary = null): string
    {
        return $this->drafting()->draftSequenceStep($sequenceName, $stepNumber, $totalSteps, $actionType, $delayDays, $previousStepSummary);
    }
}
