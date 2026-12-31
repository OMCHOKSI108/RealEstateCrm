<?php

namespace App\Http\Controllers\Concerns\GoalController;

trait Forecast
{
    /**
     * AI Forecast endpoint (AJAX).
     */
    public function forecast(\Illuminate\Http\Request $request)
    {
        $request->validate(['goal_id' => \App\Support\Constants::VALIDATION_RULES['REQUIRED_INTEGER_EXISTS_GOALS_ID_f9cacd9a']]);
        $goal = \App\Models\Goal::findOrFail($request->goal_id);
        $currentValue = $goal->getCurrentValue();
        $targetValue = (float) $goal->target_value;
        $progressPct = $goal->getProgressPercentage();
        $totalDays = $goal->start_date->diffInDays($goal->end_date);
        $daysElapsed = max(1, $goal->start_date->diffInDays(now()->startOfDay()));
        $daysRemaining = max(0, now()->startOfDay()->diffInDays($goal->end_date));
        // Linear projection
        $dailyRate = $daysElapsed > 0 ? $currentValue / $daysElapsed : 0;
        $projectedValue = round($currentValue + $dailyRate * $daysRemaining, 2);
        // Projected completion date
        $projectedCompletionDate = null;
        if ($dailyRate > 0 && $currentValue < $targetValue) {
            $daysNeeded = ceil(($targetValue - $currentValue) / $dailyRate);
            $projectedCompletionDate = now()->addDays($daysNeeded)->format('Y-m-d');
        } elseif ($currentValue >= $targetValue) {
            $projectedCompletionDate = now()->format('Y-m-d');
        }
        $result = ['projected_value' => $projectedValue, 'projected_completion_date' => $projectedCompletionDate, 'current_value' => $currentValue, 'target_value' => $targetValue, 'daily_rate' => round($dailyRate, 2), 'days_remaining' => $daysRemaining, 'ai_insight' => null];
        // Try AI forecast if available
        $tenant = auth()->user()->tenant;
        if ($tenant->ai_enabled) {
            try {
                $aiService = new \App\Services\AiService($tenant);
                if ($aiService->isAvailable()) {
                    $metricLabel = \App\Models\Goal::metricLabel($goal->metric);
                    $paceStatus = $goal->getPaceStatus();
                    $kpiData = [\App\Support\Constants::ENUM_METRIC => $metricLabel, 'current_value' => $currentValue, 'target_value' => $targetValue, 'progress_pct' => round($progressPct, 1), 'pace_status' => $paceStatus, 'projected_value' => $projectedValue, 'days_remaining' => $daysRemaining, 'daily_rate' => round($dailyRate, 2), 'period' => $goal->period];
                    $result['ai_insight'] = $aiService->generateGoalForecast($kpiData);
                }
            } catch (\Throwable $e) {
                // AI unavailable, continue with linear projection
            }
        }
        return response()->json($result);
    }
}
