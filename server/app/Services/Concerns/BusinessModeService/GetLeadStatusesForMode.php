<?php

namespace App\Services\Concerns\BusinessModeService;

trait GetLeadStatusesForMode
{
    /**
     * Lead status keys valid for an explicit mode, independent of the
     * currently authenticated tenant.
     */
    public static function getLeadStatusesForMode(string $mode): array
    {
        return $mode === \App\Support\Constants::ENUM_REALESTATE ? self::REALESTATE_LEAD_STATUSES : self::WHOLESALE_LEAD_STATUSES;
    }
}
