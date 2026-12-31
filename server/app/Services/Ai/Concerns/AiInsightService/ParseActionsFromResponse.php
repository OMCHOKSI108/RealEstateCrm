<?php

namespace App\Services\Ai\Concerns\AiInsightService;

trait ParseActionsFromResponse
{
    /**
     * Parse AI response that contains narrative text + ---ACTIONS--- JSON block.
     * Falls back to extracting actions from narrative if AI didn't provide structured block.
     * Used for deal analysis (no guaranteed stage change).
     */
    public static function parseActionsFromResponse(string $raw): array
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
        // Fallback: extract actions from narrative text when AI didn't provide structured block
        if (empty($actions)) {
            $actions = self::extractActionsFromText($text);
        }
        // Always include a "Save analysis as note" action
        $actions[] = [\App\Support\Constants::ENUM_TYPE => \App\Support\Constants::ENUM_ADD_NOTE, \App\Support\Constants::ENUM_LABEL => 'Save full analysis as activity note', \App\Support\Constants::ENUM_TEXT => $text];
        return [\App\Support\Constants::ENUM_TEXT => $text, 'actions' => array_slice($actions, 0, 6)];
    }
}
