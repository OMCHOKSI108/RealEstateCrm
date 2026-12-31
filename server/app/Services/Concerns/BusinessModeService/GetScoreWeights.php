<?php

namespace App\Services\Concerns\BusinessModeService;

trait GetScoreWeights
{
    // ─── Motivation Score Weights ────────────────────────────
    public static function getScoreWeights(?\App\Models\Tenant $tenant = null): array
    {
        if (self::isRealEstate($tenant)) {
            return ['activity_engagement' => 40, 'temperature' => 25, 'showing_history' => 20, 'source_quality' => 15];
        }
        return ['list_stacking' => 50, 'temperature' => 15, 'activity' => 15, 'property_distress' => 20];
    }
}
