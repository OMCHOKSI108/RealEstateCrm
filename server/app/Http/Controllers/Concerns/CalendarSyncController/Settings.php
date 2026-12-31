<?php

namespace App\Http\Controllers\Concerns\CalendarSyncController;

trait Settings
{
    /**
     * Show calendar sync settings for the current user.
     */
    public function settings()
    {
        $user = auth()->user();
        $feedUrl = $user->calendar_feed_token ? url("/calendar/feed/{$user->calendar_feed_token}.ics") : null;
        return view('calendar.sync', ['feedUrl' => $feedUrl, 'hasToken' => (bool) $user->calendar_feed_token]);
    }
}
