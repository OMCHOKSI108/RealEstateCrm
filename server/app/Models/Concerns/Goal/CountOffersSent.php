<?php

namespace App\Models\Concerns\Goal;

trait CountOffersSent
{
    /**
     * Count deals past offer_presented stage within date range.
     */
    private function countOffersSent($start, $end): float
    {
        $isRealEstate = \App\Services\BusinessModeService::isRealEstate();
        $offerStage = $isRealEstate ? \App\Support\Constants::ENUM_OFFER_RECEIVED : \App\Support\Constants::ENUM_OFFER_PRESENTED;
        $postOfferStages = $isRealEstate ? [\App\Support\Constants::ENUM_UNDER_CONTRACT, \App\Support\Constants::ENUM_INSPECTION, \App\Support\Constants::ENUM_APPRAISAL, \App\Support\Constants::ENUM_CLOSING, \App\Support\Constants::ENUM_CLOSED_WON, \App\Support\Constants::ENUM_CLOSED_LOST] : [\App\Support\Constants::ENUM_UNDER_CONTRACT, \App\Support\Constants::ENUM_DISPOSITIONS, \App\Support\Constants::ENUM_ASSIGNED, \App\Support\Constants::ENUM_CLOSING, \App\Support\Constants::ENUM_CLOSED_WON, \App\Support\Constants::ENUM_CLOSED_LOST];
        $query = \App\Models\Deal::whereIn('stage', array_merge([$offerStage], $postOfferStages))->whereBetween('created_at', [$start->startOfDay(), $end->endOfDay()]);
        if ($this->user_id) {
            $query->where('agent_id', $this->user_id);
        }
        return (float) $query->count();
    }
}
