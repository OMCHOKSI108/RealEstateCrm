<?php

namespace App\Models\Concerns\Goal;

trait MetricLabels
{
    /**
     * Get translated metric labels.
     */
    public static function metricLabels(): array
    {
        return array_map(fn($label) => __($label), self::METRIC_LABELS);
    }
}
