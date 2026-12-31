<?php

namespace App\Http\Controllers\Concerns\GoalController;

trait CalculateDateRange
{
    /**
     * Calculate start and end dates for a given period.
     */
    private function calculateDateRange(string $period): array
    {
        $now = now();
        return match ($period) {
            \App\Support\Constants::ENUM_WEEKLY => ['start' => $now->copy()->startOfWeek(), 'end' => $now->copy()->endOfWeek()],
            \App\Support\Constants::ENUM_MONTHLY => ['start' => $now->copy()->startOfMonth(), 'end' => $now->copy()->endOfMonth()],
            \App\Support\Constants::ENUM_QUARTERLY => ['start' => $now->copy()->firstOfQuarter(), 'end' => $now->copy()->lastOfQuarter()],
            \App\Support\Constants::ENUM_YEARLY => ['start' => $now->copy()->startOfYear(), 'end' => $now->copy()->endOfYear()],
            default => ['start' => $now->copy()->startOfMonth(), 'end' => $now->copy()->endOfMonth()],
        };
    }
}
