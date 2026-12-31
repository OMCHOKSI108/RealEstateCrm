<?php

namespace App\Http\Controllers\Concerns\LeadController;

trait Store
{
    public function store(\App\Http\Requests\LeadRequest $request)
    {
        $this->authorize('create', \App\Models\Lead::class);
        $data = $request->validated();
        $data['tenant_id'] = auth()->user()->tenant_id;
        // Handle custom fields — store as JSON, remove empty values
        if (isset($data['custom_fields'])) {
            $data['custom_fields'] = array_filter($data['custom_fields'], fn($v) => $v !== null && $v !== '');
        }
        if (auth()->user()->isAgent()) {
            $data['agent_id'] = auth()->id();
        }
        $lead = \App\Models\Lead::create($data);
        app(\App\Services\MotivationScoreService::class)->recalculate($lead);
        // AI auto-qualify temperature
        if (auth()->user()->tenant->ai_enabled) {
            \App\Jobs\AutoQualifyLead::dispatch($lead, auth()->user()->tenant);
        }
        \App\Models\AuditLog::log('lead.created', $lead);
        \App\Facades\Hooks::doAction('lead.created', $lead);
        \App\Services\WebhookService::dispatch('lead.created', ['lead_id' => $lead->id, 'first_name' => $lead->first_name, 'last_name' => $lead->last_name, \App\Support\Constants::ENUM_EMAIL => $lead->email, 'phone' => $lead->phone, 'source' => $lead->lead_source, \App\Support\Constants::ENUM_STATUS => $lead->status], auth()->user()->tenant_id);
        // Notify assigned agent
        if ($lead->agent_id) {
            $tenant = auth()->user()->tenant;
            if ($tenant->wantsNotification(\App\Support\Constants::ENUM_LEAD_ASSIGNED)) {
                $lead->agent->notify(new \App\Notifications\LeadAssigned($lead, $tenant));
            }
        }
        return redirect()->route('leads.show', $lead)->with('success', __('Lead created successfully.'));
    }
}
