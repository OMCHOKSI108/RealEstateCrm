<?php

namespace App\Services\Ai\Concerns\AiInsightService;

trait ModeLabel
{
    /**
     * Get the business mode context string for AI prompts.
     */
    private static function modeLabel(): string
    {
        return \App\Services\BusinessModeService::isRealEstate() ? 'real estate agent' : 'real estate wholesaling';
    }
}
