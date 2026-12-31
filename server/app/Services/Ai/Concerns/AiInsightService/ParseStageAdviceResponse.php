<?php

namespace App\Services\Ai\Concerns\AiInsightService;

trait ParseStageAdviceResponse
{
    /**
     * Parse AI response for stage advice — guarantees a stage_change action is present.
     */
    public static function parseStageAdviceResponse(string $raw, string $currentStage, ?string $nextStage): array
    {
        $parts = preg_split('/\n*---ACTIONS---\n*/i', $raw, 2);
        $text = trim($parts[0] ?? $raw);
        $actions = [];
        if (isset($parts[1])) {
            $jsonStr = trim($parts[1]);
            $jsonStr = preg_replace('/^```(?:json)?\s*|\s*```$/i', '', $jsonStr);
            $parsed = json_decode(trim($jsonStr), true);
            if (is_array($parsed)) {
                $actions = self::validateActions($parsed);
            }
        }
        // Fallback: extract actions from narrative text
        if (empty($actions)) {
            $actions = self::extractActionsFromText($text);
        }
        // Guarantee a stage_change action exists — this is what makes Stage Advice different
        $hasStageChange = false;
        foreach ($actions as $action) {
            if ($action[\App\Support\Constants::ENUM_TYPE] === \App\Support\Constants::ENUM_STAGE_CHANGE) {
                $hasStageChange = true;
                break;
            }
        }
        if (!$hasStageChange) {
            // Try to detect stage recommendation from the text
            $detectedStage = self::detectStageFromText($text, $currentStage);
            if ($detectedStage && $detectedStage !== $currentStage) {
                $stageLabel = \App\Models\Deal::stageLabel($detectedStage);
                array_unshift($actions, [\App\Support\Constants::ENUM_TYPE => \App\Support\Constants::ENUM_STAGE_CHANGE, \App\Support\Constants::ENUM_LABEL => "Move to {$stageLabel}", 'stage' => $detectedStage]);
            } elseif ($nextStage) {
                // Default: suggest advancing to the next stage
                $stageLabel = \App\Models\Deal::stageLabel($nextStage);
                array_unshift($actions, [\App\Support\Constants::ENUM_TYPE => \App\Support\Constants::ENUM_STAGE_CHANGE, \App\Support\Constants::ENUM_LABEL => "Advance to {$stageLabel}", 'stage' => $nextStage]);
            }
        } else {
            // Ensure stage_change is FIRST in the list
            usort($actions, fn($a, $b) => ($a[\App\Support\Constants::ENUM_TYPE] === \App\Support\Constants::ENUM_STAGE_CHANGE ? 0 : 1) - ($b[\App\Support\Constants::ENUM_TYPE] === \App\Support\Constants::ENUM_STAGE_CHANGE ? 0 : 1));
        }
        // Always include a "Save advice as note" action
        $actions[] = [\App\Support\Constants::ENUM_TYPE => \App\Support\Constants::ENUM_ADD_NOTE, \App\Support\Constants::ENUM_LABEL => 'Save stage advice as activity note', \App\Support\Constants::ENUM_TEXT => $text];
        return [\App\Support\Constants::ENUM_TEXT => $text, 'actions' => array_slice($actions, 0, 6)];
    }
}
