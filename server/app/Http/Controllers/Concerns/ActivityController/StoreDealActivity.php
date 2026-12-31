<?php

namespace App\Http\Controllers\Concerns\ActivityController;

trait StoreDealActivity
{
    /**
     * Store a new activity log entry for a deal.
     */
    public function storeDealActivity(\Illuminate\Http\Request $request, \App\Models\Deal $deal)
    {
        $this->authorizeDeal($deal);
        $request->validate([\App\Support\Constants::ENUM_TYPE => \App\Support\Constants::VALIDATION_RULES['REQUIRED_STRING_MAX_50_e9844b20'], 'subject' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_STRING_MAX_255_ce922edf'], 'body' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_STRING_c3ac9b46']]);
        $activity = \App\Models\Activity::create(['tenant_id' => auth()->user()->tenant_id, 'deal_id' => $deal->id, 'agent_id' => auth()->id(), \App\Support\Constants::ENUM_TYPE => $request->type, 'subject' => $request->subject, 'body' => $request->body, 'logged_at' => now()]);
        event(new \App\Events\ActivityLogged($activity));
        \App\Facades\Hooks::doAction('activity.logged', $activity);
        if ($request->expectsJson()) {
            return response()->json(['success' => true, 'id' => $activity->id]);
        }
        return redirect()->route('deals.show', $deal)->with('success', __('Activity logged successfully.'));
    }
}
