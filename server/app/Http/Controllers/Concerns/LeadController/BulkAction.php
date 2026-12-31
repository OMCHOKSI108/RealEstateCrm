<?php

namespace App\Http\Controllers\Concerns\LeadController;

trait BulkAction
{
    public function bulkAction(\Illuminate\Http\Request $request)
    {
        $this->authorize('bulkUpdate', \App\Models\Lead::class);
        $request->validate(['ids' => \App\Support\Constants::VALIDATION_RULES['REQUIRED_ARRAY_MIN_1_MAX_500_b575faca'], 'ids.*' => 'integer', \App\Support\Constants::ENUM_ACTION => \App\Support\Constants::VALIDATION_RULES['REQUIRED_IN_ASSIGN_STATUS_DELETE_5c0d4f28'], 'agent_id' => \App\Support\Constants::VALIDATION_RULES['REQUIRED_IF_ACTION_ASSIGN_NULLABLE_INTEGER_EXISTS_USERS_ID_41a79baf'], \App\Support\Constants::ENUM_STATUS => \App\Support\Constants::VALIDATION_RULES['REQUIRED_IF_ACTION_STATUS_NULLABLE_STRING_ea376e6f']]);
        $query = \App\Models\Lead::whereIn('id', $request->ids);
        // Agent scoping - agents can only bulk-act on their own leads
        if (auth()->user()->isAgent()) {
            $query->where('agent_id', auth()->id());
        }
        $leads = $query->get();
        $count = $leads->count();
        switch ($request->action) {
            case \App\Support\Constants::ENUM_ASSIGN:
                // Verify target agent belongs to same tenant
                $targetAgent = \App\Models\User::where('id', $request->agent_id)->where('tenant_id', auth()->user()->tenant_id)->firstOrFail();
                foreach ($leads as $lead) {
                    $lead->update(['agent_id' => $targetAgent->id]);
                }
                $message = "{$count} lead(s) assigned to {$targetAgent->name}.";
                break;
            case \App\Support\Constants::ENUM_STATUS:
                $validStatuses = \App\Services\CustomFieldService::getValidSlugs('lead_status');
                if (!in_array($request->status, $validStatuses)) {
                    return redirect()->back()->with('error', 'Invalid status.');
                }
                foreach ($leads as $lead) {
                    $oldStatus = $lead->status;
                    $lead->update([\App\Support\Constants::ENUM_STATUS => $request->status]);
                    if ($oldStatus !== $request->status) {
                        event(new \App\Events\LeadStatusChanged($lead, $oldStatus));
                        \App\Facades\Hooks::doAction('lead.status_changed', $lead, $oldStatus);
                    }
                }
                $message = "{$count} lead(s) status updated.";
                break;
            case \App\Support\Constants::ENUM_DELETE:
                foreach ($leads as $lead) {
                    $lead->delete();
                    \App\Models\AuditLog::log('lead.deleted', $lead);
                }
                $message = "{$count} lead(s) deleted.";
                break;
        }
        return redirect()->route('leads.index')->with('success', $message);
    }
}
