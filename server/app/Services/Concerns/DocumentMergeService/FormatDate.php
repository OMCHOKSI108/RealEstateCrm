<?php

namespace App\Services\Concerns\DocumentMergeService;

trait FormatDate
{
    /**
     * Format a date value to human-readable string.
     */
    protected function formatDate($date): string
    {
        if (!$date) {
            return '';
        }
        if ($date instanceof \Carbon\Carbon) {
            return \Fmt::date($date);
        }
        try {
            return \Fmt::date(\Carbon\Carbon::parse($date));
        } catch (\Exception $e) {
            return (string) $date;
        }
    }
}
