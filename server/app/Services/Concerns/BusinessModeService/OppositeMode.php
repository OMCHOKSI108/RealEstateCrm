<?php

namespace App\Services\Concerns\BusinessModeService;

trait OppositeMode
{
    /**
     * The mode a tenant would move to if it switched. Only two modes exist.
     */
    public static function oppositeMode(string $mode): string
    {
        return $mode === \App\Support\Constants::ENUM_REALESTATE ? \App\Support\Constants::ENUM_WHOLESALE : \App\Support\Constants::ENUM_REALESTATE;
    }
}
