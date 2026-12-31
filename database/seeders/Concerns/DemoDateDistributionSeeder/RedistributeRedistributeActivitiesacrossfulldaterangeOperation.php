<?php

namespace Database\Seeders\Concerns\DemoDateDistributionSeeder;

trait RedistributeRedistributeActivitiesacrossfulldaterangeOperation
{
    private function redistributeRedistributeActivitiesacrossfulldaterange($startDate, $endDate, $lead)
    {
        // ── Redistribute Activities across full date range ──
        $activities = \App\Models\Activity::orderBy('id')->get();
        foreach ($activities as $activity) {
            // Spread activities across the full range, clustering around their lead's created_at
            $lead = \App\Models\Lead::find($activity->lead_id);
            $baseDate = $lead ? \Carbon\Carbon::parse($lead->created_at) : $this->randomDateInRange($startDate, $endDate);
            $activityDate = $this->randomDateInRange($baseDate, min($endDate, $baseDate->copy()->addDays(rand(0, 21))));
            \Illuminate\Support\Facades\DB::table('activities')->where('id', $activity->id)->update(['logged_at' => $activityDate, 'created_at' => $activityDate, 'updated_at' => $activityDate]);
        }
        return [$lead ?? null, $baseDate ?? null, $startDate ?? null, $endDate ?? null];
    }
}
