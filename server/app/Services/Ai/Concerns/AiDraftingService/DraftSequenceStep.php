<?php

namespace App\Services\Ai\Concerns\AiDraftingService;

trait DraftSequenceStep
{
    public function draftSequenceStep(string $sequenceName, int $stepNumber, int $totalSteps, string $actionType, int $delayDays, ?string $previousStepSummary = null): string
    {
        $typeLabels = [\App\Support\Constants::ENUM_SMS => 'SMS', \App\Support\Constants::ENUM_EMAIL => 'Email', \App\Support\Constants::ENUM_VOICEMAIL => 'Voicemail Drop', \App\Support\Constants::ENUM_TASK => 'Task Reminder', \App\Support\Constants::ENUM_DIRECT_MAIL => 'Direct Mail Piece'];
        $typeLabel = $typeLabels[$actionType] ?? ucfirst($actionType);
        $system = "You are a " . self::modeLabel() . " copywriter. Write drip sequence message templates for motivated seller outreach. Use {first_name}, {last_name}, {address}, and {company_name} as merge tags. Be empathetic, professional, and solution-oriented. SMS must be under 160 characters. Emails should be 100-150 words. Voicemail scripts should be 30-45 seconds when read aloud. Direct mail should be letter-format, 150-200 words. Tasks should be brief action items. Output ONLY the template - no introductions, no preamble, no commentary.";
        $prompt = "Write a {$typeLabel} template for step {$stepNumber} of {$totalSteps} in the \"{$sequenceName}\" drip sequence.\n";
        $prompt .= "This step fires {$delayDays} day(s) after " . ($stepNumber === 1 ? 'enrollment' : 'the previous step') . ".\n";
        if ($previousStepSummary) {
            $prompt .= "The previous step was: {$previousStepSummary}\n";
        }
        $prompt .= "\nGuidelines:\n";
        if ($stepNumber === 1) {
            $prompt .= "- This is the first contact. Introduce yourself and express interest in their property.\n";
        } elseif ($stepNumber === $totalSteps) {
            $prompt .= "- This is the final step. Create a sense of closing/last chance without being aggressive.\n";
        } else {
            $prompt .= "- This is a follow-up. Reference that you've reached out before. Add value or a new angle.\n";
        }
        $prompt .= "- Use merge tags: {first_name}, {last_name}, {address}, {company_name}\n";
        $prompt .= "\nWrite ONLY the message template, no subject line or labels:";
        return $this->provider->chat($system, $prompt);
    }
}
