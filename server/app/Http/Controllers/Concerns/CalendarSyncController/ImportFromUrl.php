<?php

namespace App\Http\Controllers\Concerns\CalendarSyncController;

trait ImportFromUrl
{
    /**
     * Import events from an external iCal URL.
     */
    public function importFromUrl(\Illuminate\Http\Request $request)
    {
        $request->validate(['ical_url' => \App\Support\Constants::VALIDATION_RULES['REQUIRED_URL_37813b38']]);
        $user = auth()->user();
        $url = $request->input('ical_url');
        if (!$this->isUrlSafe($url)) {
            return redirect()->route('calendar.sync')->with('error', __('The provided URL is not allowed. Only public HTTP/HTTPS URLs are accepted.'));
        }
        try {
            $content = @file_get_contents($url);
        } catch (\Throwable $e) {
            $content = false;
        }
        if ($content === false) {
            return redirect()->route('calendar.sync')->with('error', __('Could not fetch the calendar URL. Please check the URL and try again.'));
        }
        $events = $this->parseIcal($content);
        if (empty($events)) {
            return redirect()->route('calendar.sync')->with('error', __('No events found in the provided calendar.'));
        }
        $imported = 0;
        foreach ($events as $event) {
            if (!$event['summary'] || !$event['dtstart']) {
                continue;
            }
            \App\Models\Task::create(['tenant_id' => $user->tenant_id, 'agent_id' => $user->id, 'title' => \Illuminate\Support\Str::limit($event['summary'], 255), 'due_date' => $event['dtstart'], 'is_completed' => false]);
            $imported++;
        }
        return redirect()->route('calendar.sync')->with('success', __(':count events imported as tasks.', ['count' => $imported]));
    }
}
