<?php

namespace App\Http\Controllers\Concerns\AiController;

trait ApplyLeadDnc
{
    /**
     * POST /ai/apply-lead-dnc
     * Mark a lead as Do Not Contact.
     */
    public function applyLeadDnc(\Illuminate\Http\Request $request)
    {
        $request->validate(['lead_id' => \App\Support\Constants::VALIDATION_RULES['REQUIRED_INTEGER_9f6679f3']]);
        $lead = \App\Models\Lead::findOrFail($request->lead_id);
        $this->authorize(\App\Support\Constants::ENUM_UPDATE, $lead);
        $lead->update([\App\Support\Constants::ENUM_DO_NOT_CONTACT => true]);
        \App\Models\AuditLog::log('lead.marked_dnc', $lead, null, [\App\Support\Constants::ENUM_DO_NOT_CONTACT => true]);
        return response()->json(['success' => true, 'message' => __('Lead marked as Do Not Contact.')]);
    }
}
