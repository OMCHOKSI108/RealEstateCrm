<?php

namespace App\Services\Ai\Concerns\AiDraftingService;

trait ModeLabel
{
    private static function modeLabel(): string
    {
        return \App\Services\BusinessModeService::isRealEstate() ? 'real estate agent' : 'real estate wholesaling';
    }
}
