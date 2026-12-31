<?php

namespace App\Http\Controllers\Concerns\CalendarSyncController;

trait BuildIcal
{
    /**
     * Build iCal content string from tasks and activities.
     */
    protected function buildIcal(\App\Models\User $user, $tasks, $activities): string
    {
        $lines = [];
        $lines[] = 'BEGIN:VCALENDAR';
        $lines[] = 'VERSION:2.0';
        $lines[] = 'PRODID:-//RRRGroupCRM//Calendar//EN';
        $lines[] = 'CALSCALE:GREGORIAN';
        $lines[] = 'METHOD:PUBLISH';
        $lines[] = 'X-WR-CALNAME:RRRGroupCRM - ' . $this->escapeIcalText($user->name);
        foreach ($tasks as $task) {
            $lines[] = 'BEGIN:VEVENT';
            $lines[] = 'UID:task-' . $task->id . '@rrrgroupcrm';
            $lines[] = 'DTSTART;VALUE=DATE:' . $task->due_date->format('Ymd');
            $lines[] = 'SUMMARY:' . $this->escapeIcalText('Task: ' . $task->title);
            $description = '';
            if ($task->lead) {
                $description = $task->lead->first_name . ' ' . $task->lead->last_name;
            }
            $lines[] = 'DESCRIPTION:' . $this->escapeIcalText($description);
            $lines[] = 'STATUS:' . ($task->is_completed ? 'COMPLETED' : 'CONFIRMED');
            $lines[] = 'DTSTAMP:' . now()->utc()->format('Ymd\THis\Z');
            $lines[] = 'END:VEVENT';
        }
        foreach ($activities as $activity) {
            $lines[] = 'BEGIN:VEVENT';
            $lines[] = 'UID:activity-' . $activity->id . '@rrrgroupcrm';
            $lines[] = 'DTSTART;VALUE=DATE:' . $activity->logged_at->format('Ymd');
            $summary = ucfirst($activity->type) . ($activity->subject ? ': ' . $activity->subject : '');
            $lines[] = 'SUMMARY:' . $this->escapeIcalText($summary);
            $description = '';
            if ($activity->lead) {
                $description = $activity->lead->first_name . ' ' . $activity->lead->last_name;
            }
            $lines[] = 'DESCRIPTION:' . $this->escapeIcalText($description);
            $lines[] = 'STATUS:CONFIRMED';
            $lines[] = 'DTSTAMP:' . now()->utc()->format('Ymd\THis\Z');
            $lines[] = 'END:VEVENT';
        }
        $lines[] = 'END:VCALENDAR';
        return implode("\r\n", $lines) . "\r\n";
    }
}
