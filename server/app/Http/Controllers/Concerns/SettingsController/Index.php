<?php

namespace App\Http\Controllers\Concerns\SettingsController;

trait Index
{
    public function index()
    {
        $tenant = auth()->user()->tenant;
        $teamMembers = \App\Models\User::withoutGlobalScopes()->where('tenant_id', $tenant->id)->where('id', '!=', auth()->id())->with('role')->get();
        $roles = \App\Models\Role::where(function ($q) use ($tenant) {
            $q->where('is_system', true)->orWhere('tenant_id', $tenant->id);
        })->get();
        $modeRoles = \App\Services\BusinessModeService::isRealEstate($tenant) ? \App\Services\BusinessModeService::REALESTATE_ROLES : \App\Services\BusinessModeService::WHOLESALE_ROLES;
        $roles = $roles->filter(fn($role) => !$role->is_system || in_array($role->name, $modeRoles));
        $leadSourceCosts = \App\Models\LeadSourceCost::where('tenant_id', $tenant->id)->pluck('monthly_budget', 'lead_source');
        $webhooks = \App\Models\Webhook::where('tenant_id', $tenant->id)->latest()->get();
        $updateManager = app(\App\Services\UpdateManagerService::class);
        $updateManagerReady = $updateManager->schemaReady();
        $preparedUpdate = $updateManager->preparedUpdateForTenant($tenant->id);
        $updateHistory = $updateManager->historyForTenant($tenant->id);
        $manualSnapshots = $updateManager->manualSnapshotsForTenant($tenant->id);
        // For backward compat, pass as both 'agents' and 'teamMembers'
        $agents = $teamMembers;
        // Every team member, including the current admin: deleting a member
        // requires handing their records to somebody who remains.
        $reassignTargets = \App\Models\User::withoutGlobalScopes()->where('tenant_id', $tenant->id)->orderBy('name')->get();
        $businessModeImpact = $this->businessModeImpact($tenant);
        return view('settings.index', compact('tenant', 'agents', 'teamMembers', \App\Support\Constants::ENUM_ROLES, 'leadSourceCosts', 'webhooks', 'preparedUpdate', 'updateHistory', 'manualSnapshots', 'updateManagerReady', 'reassignTargets', 'businessModeImpact'));
    }
}
