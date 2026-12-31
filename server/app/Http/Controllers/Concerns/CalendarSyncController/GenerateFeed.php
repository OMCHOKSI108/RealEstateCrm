<?php

namespace App\Http\Controllers\Concerns\CalendarSyncController;

trait GenerateFeed
{
    /**
     * Generate or regenerate the user's iCal feed token.
     */
    public function generateFeed()
    {
        $user = auth()->user();
        $user->calendar_feed_token = bin2hex(random_bytes(32));
        $user->save();
        $feedUrl = url("/calendar/feed/{$user->calendar_feed_token}.ics");
        return redirect()->route('calendar.sync')->with('success', __('Calendar feed URL generated successfully.'))->with('feedUrl', $feedUrl);
    }
}
