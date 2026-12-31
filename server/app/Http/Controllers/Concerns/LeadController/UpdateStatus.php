<?php

namespace App\Http\Controllers\Concerns\LeadController;

trait UpdateStatus
{
    public function updateStatus(\Illuminate\Http\Request $request, \App\Models\Lead $lead)
    {
        $this->authorize(\App\Support\Constants::ENUM_UPDATE, $lead);
        $validStatuses = implode(',', \App\Services\CustomFieldService::getValidSlugs('lead_status'));
        $request->validate([\App\Support\Constants::ENUM_STATUS => "required|in:{$validStatuses}"]);
        $oldStatus = $lead->status;
        $lead->update([\App\Support\Constants::ENUM_STATUS => $request->status]);
        if ($oldStatus !== $lead->status) {
            event(new \App\Events\LeadStatusChanged($lead, $oldStatus));
            \App\Facades\Hooks::doAction('lead.status_changed', $lead, $oldStatus);
        }
        return response()->json(['success' => true]);
    }
}
