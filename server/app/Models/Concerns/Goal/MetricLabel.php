<?php

namespace App\Models\Concerns\Goal;

trait MetricLabel
{
    /**
     * Get translated metric label.
     */
    public static function metricLabel(string $metric): string
    {
        return __(self::METRIC_LABELS[$metric] ?? ucwords(str_replace('_', ' ', $metric)));
    }
}
