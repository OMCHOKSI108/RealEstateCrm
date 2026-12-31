<?php

namespace App\Http\Controllers\Concerns\ActivityController;

trait Store
{
    /**
     * Store a new activity log entry for a lead.
     */
    public function store(\App\Http\Requests\ActivityRequest $request, \App\Models\Lead $lead)
    {
        $this->authorizeLead($lead);
        // Check DNC/timezone restrictions for outreach activity types
        if (in_array($request->type, \App\Services\CustomFieldService::$outreachActivityTypes)) {
            $dncService = app(\App\Services\DncService::class);
            $check = $dncService->canContact($lead);
            if (!$check['allowed']) {
                return redirect()->route('leads.show', $lead)->with('error', $check['reason']);
            }
        }
        $activity = \App\Models\Activity::create(['tenant_id' => auth()->user()->tenant_id, 'lead_id' => $lead->id, 'agent_id' => auth()->id(), \App\Support\Constants::ENUM_TYPE => $request->type, 'subject' => $request->subject, 'body' => $request->body, 'logged_at' => now()]);
        app(\App\Services\MotivationScoreService::class)->recalculate($lead);
        event(new \App\Events\ActivityLogged($activity));
        \App\Facades\Hooks::doAction('activity.logged', $activity);
        return redirect()->route('leads.show', $lead)->with('success', 'Activity logged successfully.');
    }
}
