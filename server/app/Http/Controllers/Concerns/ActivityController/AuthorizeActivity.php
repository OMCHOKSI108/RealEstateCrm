<?php

namespace App\Http\Controllers\Concerns\ActivityController;

trait AuthorizeActivity
{
    private function authorizeActivity(\App\Models\Activity $activity): void
    {
        $user = auth()->user();
        // Agents can only edit/delete their own activities; admins can edit/delete any
        if ($user->isAgent() && $activity->agent_id !== $user->id) {
            abort(403);
        }
    }
}
