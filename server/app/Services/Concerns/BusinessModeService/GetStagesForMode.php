<?php

namespace App\Services\Concerns\BusinessModeService;

trait GetStagesForMode
{
    /**
     * Pipeline stage keys valid for an explicit mode, independent of the
     * currently authenticated tenant. Used to preview the impact of a switch.
     */
    public static function getStagesForMode(string $mode): array
    {
        return $mode === \App\Support\Constants::ENUM_REALESTATE ? self::REALESTATE_STAGES : self::WHOLESALE_STAGES;
    }
}
