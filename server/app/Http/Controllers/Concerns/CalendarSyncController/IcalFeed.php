<?php

namespace App\Http\Controllers\Concerns\CalendarSyncController;

trait IcalFeed
{
    /**
     * Public iCal feed endpoint (no auth required).
     * Serves an .ics file for the user identified by token.
     */
    public function icalFeed(string $token)
    {
        $user = \App\Models\User::where('calendar_feed_token', $token)->first();
        if (!$user) {
            abort(404);
        }
        $now = now();
        $startDate = $now->copy()->subDays(30);
        $endDate = $now->copy()->addDays(90);
        // Fetch tasks for the user within the date range (bypass TenantScope by querying with tenant_id)
        $tasks = \App\Models\Task::withoutGlobalScopes()->with(\App\Support\Constants::ENUM_LEAD)->where('tenant_id', $user->tenant_id)->where('agent_id', $user->id)->whereBetween('due_date', [$startDate->toDateString(), $endDate->toDateString()])->get();
        // Fetch activities (meetings & calls) for the user within the date range
        $activities = \App\Models\Activity::withoutGlobalScopes()->with(\App\Support\Constants::ENUM_LEAD)->where('tenant_id', $user->tenant_id)->where('agent_id', $user->id)->whereIn(\App\Support\Constants::ENUM_TYPE, [\App\Support\Constants::ENUM_MEETING, \App\Support\Constants::ENUM_CALL])->whereNotNull('logged_at')->whereBetween('logged_at', [$startDate, $endDate])->get();
        $ical = $this->buildIcal($user, $tasks, $activities);
        return response($ical, 200, ['Content-Type' => 'text/calendar; charset=utf-8', 'Content-Disposition' => 'inline; filename="rrrgroupcrm-calendar.ics"']);
    }
}
