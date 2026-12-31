<?php

namespace App\Http\Controllers\Concerns\LeadController;

trait Show
{
    public function show(\App\Models\Lead $lead)
    {
        $this->authorize('view', $lead);
        $lead->load([\App\Support\Constants::ENUM_AGENT, \App\Support\Constants::ENUM_PROPERTY, 'activities', 'tasks', \App\Support\Constants::ENUM_DEALS, 'lists', 'photos.uploader', 'sequenceEnrollments.sequence.steps']);
        $sequences = \App\Models\Sequence::where('is_active', true)->get();
        $assignmentHistory = app(\App\Services\AssignmentHistoryService::class)->getHistory($lead);
        return view('leads.show', compact(\App\Support\Constants::ENUM_LEAD, 'sequences', 'assignmentHistory'));
    }
}
