<?php

namespace App\Http\Controllers\Concerns\ActivityController;

trait Update
{
    /**
     * Update an activity log entry via AJAX.
     */
    public function update(\Illuminate\Http\Request $request, \App\Models\Activity $activity)
    {
        $this->authorizeActivity($activity);
        $request->validate(['subject' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_STRING_MAX_255_ce922edf'], 'body' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_STRING_c3ac9b46']]);
        $activity->update(['subject' => $request->subject, 'body' => $request->body]);
        \App\Models\AuditLog::log('activity.updated', $activity);
        if ($request->expectsJson()) {
            return response()->json(['success' => true]);
        }
        return redirect()->route('leads.show', $activity->lead_id)->with('success', 'Activity updated.');
    }
}
