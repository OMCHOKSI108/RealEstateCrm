<?php

namespace App\Http\Controllers\Concerns\LeadController;

trait Destroy
{
    public function destroy(\App\Models\Lead $lead)
    {
        $this->authorize(\App\Support\Constants::ENUM_DELETE, $lead);
        $lead->delete();
        \App\Models\AuditLog::log('lead.deleted', $lead);
        return redirect()->route('leads.index')->with('success', __('Lead deleted successfully.'));
    }
}
