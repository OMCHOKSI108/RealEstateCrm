<?php

namespace App\Services\Concerns\BusinessModeService;

trait SetModeOverride
{
    public static function setModeOverride(?string $mode): void
    {
        static::$modeOverride = $mode;
    }
}
