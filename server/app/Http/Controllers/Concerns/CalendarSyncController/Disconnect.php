<?php

namespace App\Http\Controllers\Concerns\CalendarSyncController;

trait Disconnect
{
    /**
     * Remove the user's calendar feed token (disconnect).
     */
    public function disconnect()
    {
        $user = auth()->user();
        $user->calendar_feed_token = null;
        $user->save();
        return redirect()->route('calendar.sync')->with('success', __('Calendar feed disconnected.'));
    }
}
