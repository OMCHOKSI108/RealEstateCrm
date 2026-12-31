<?php

namespace App\Services\Ai\Concerns\AiDraftingService;

trait GenerateAllSequenceSteps
{
    public function generateAllSequenceSteps(string $sequenceName, array $steps): array
    {
        $stepList = '';
        foreach ($steps as $index => $step) {
            $stepList .= "Step " . ($index + 1) . ": {$step['action_type']} after {$step['delay_days']} day(s)\n";
        }
        $system = "You are a " . self::modeLabel() . " copywriter. Generate message templates for ALL steps of a drip sequence. Use merge tags: {first_name}, {last_name}, {address}, {company_name}. SMS must be under 160 chars. Emails 100-150 words. Voicemails 30-45 seconds. Direct mail 150-200 words. Tasks should be brief action items. Return ONLY a JSON array of strings where each element is the template for that step, in order. No preamble.";
        $response = $this->provider->chat($system, "Sequence: \"{$sequenceName}\"\n{$stepList}\nGenerate templates as a JSON array:", ['max_tokens' => 3000]);
        $parsed = $this->extractJsonArray($response);
        if (is_array($parsed) && count($parsed) === count($steps)) {
            return $parsed;
        }
        return [];
    }
}
