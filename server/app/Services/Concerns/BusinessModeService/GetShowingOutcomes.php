<?php

namespace App\Services\Concerns\BusinessModeService;

trait GetShowingOutcomes
{
    // ─── Showing & Open House Helpers ───────────────────────
    public static function getShowingOutcomes(): array
    {
        return [\App\Support\Constants::ENUM_INTERESTED => __('Interested'), \App\Support\Constants::ENUM_NOT_INTERESTED => __('Not Interested'), \App\Support\Constants::ENUM_MADE_OFFER => __('Made Offer'), \App\Support\Constants::ENUM_NEEDS_SECOND_SHOWING => __('Needs Second Showing')];
    }
}
