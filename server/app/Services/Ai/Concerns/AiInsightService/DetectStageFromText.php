<?php

namespace App\Services\Ai\Concerns\AiInsightService;

trait DetectStageFromText
{
    /**
     * Try to detect which stage the AI text is recommending.
     */
    private static function detectStageFromText(string $text, string $currentStage): ?string
    {
        $stageNames = \App\Models\Deal::stages();
        $lowerText = strtolower($text);
        foreach ($stageNames as $slug => $label) {
            if ($slug === $currentStage) {
                continue;
            }
            $patterns = ['move (?:this deal )?to ' . preg_quote(strtolower($label), '/'), 'advance (?:this deal )?to ' . preg_quote(strtolower($label), '/'), 'transition (?:this deal )?to ' . preg_quote(strtolower($label), '/'), 'should (?:be |move )(?:to |in )' . preg_quote(strtolower($label), '/'), 'recommend(?:ed)? (?:moving|advancing) to ' . preg_quote(strtolower($label), '/'), 'ready (?:for|to move to) ' . preg_quote(strtolower($label), '/'), 'move (?:this deal )?to ' . preg_quote(str_replace('_', ' ', $slug), '/'), 'advance (?:this deal )?to ' . preg_quote(str_replace('_', ' ', $slug), '/')];
            foreach ($patterns as $pattern) {
                if (preg_match('/' . $pattern . '/i', $lowerText)) {
                    return $slug;
                }
            }
        }
        return null;
    }
}
