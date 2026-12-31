<?php

namespace App\Http\Controllers\Concerns\ActivityController;

trait Destroy
{
    /**
     * Delete an activity log entry via AJAX.
     */
    public function destroy(\App\Models\Activity $activity)
    {
        $this->authorizeActivity($activity);
        $leadId = $activity->lead_id;
        $activity->delete();
        \App\Models\AuditLog::log('activity.deleted', $activity);
        if (request()->expectsJson()) {
            return response()->json(['success' => true]);
        }
        return redirect()->route('leads.show', $leadId)->with('success', 'Activity deleted.');
    }
}
