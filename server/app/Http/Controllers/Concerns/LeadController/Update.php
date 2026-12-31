<?php

namespace App\Http\Controllers\Concerns\LeadController;

trait Update
{
    public function update(\App\Http\Requests\LeadRequest $request, \App\Models\Lead $lead)
    {
        $this->authorize(\App\Support\Constants::ENUM_UPDATE, $lead);
        $oldStatus = $lead->status;
        $data = $request->validated();
        if (isset($data['custom_fields'])) {
            $data['custom_fields'] = array_filter($data['custom_fields'], fn($v) => $v !== null && $v !== '');
        }
        $lead->update($data);
        app(\App\Services\MotivationScoreService::class)->recalculate($lead);
        if ($oldStatus !== $lead->status) {
            event(new \App\Events\LeadStatusChanged($lead, $oldStatus));
            \App\Facades\Hooks::doAction('lead.status_changed', $lead, $oldStatus);
        }
        \App\Models\AuditLog::log('lead.updated', $lead);
        \App\Facades\Hooks::doAction('lead.updated', $lead);
        \App\Services\WebhookService::dispatch('lead.updated', ['lead_id' => $lead->id, 'first_name' => $lead->first_name, 'last_name' => $lead->last_name, \App\Support\Constants::ENUM_STATUS => $lead->status, 'temperature' => $lead->temperature], auth()->user()->tenant_id);
        return redirect()->route('leads.show', $lead)->with('success', __('Lead updated successfully.'));
    }
}
