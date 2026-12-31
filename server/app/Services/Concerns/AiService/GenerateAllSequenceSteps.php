<?php

namespace App\Services\Concerns\AiService;

trait GenerateAllSequenceSteps
{
    public function generateAllSequenceSteps(string $sequenceName, array $steps): array
    {
        return $this->drafting()->generateAllSequenceSteps($sequenceName, $steps);
    }
}
