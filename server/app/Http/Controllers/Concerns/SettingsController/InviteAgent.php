<?php

namespace App\Http\Controllers\Concerns\SettingsController;

trait InviteAgent
{
    public function inviteAgent(\Illuminate\Http\Request $request)
    {
        $tenant = auth()->user()->tenant;
        $modeRoleNames = \App\Services\BusinessModeService::getRoles($tenant);
        $allowedRoleIds = \App\Models\Role::where(function ($q) use ($tenant, $modeRoleNames) {
            $q->where(function ($q2) use ($modeRoleNames) {
                $q2->where('is_system', true)->whereIn('name', $modeRoleNames);
            })->orWhere('tenant_id', $tenant->id);
        })->pluck('id')->toArray();
        $request->validate(['name' => \App\Support\Constants::VALIDATION_RULES['REQUIRED_STRING_MAX_255_ba32e1bf'], \App\Support\Constants::ENUM_EMAIL => \App\Support\Constants::VALIDATION_RULES['REQUIRED_EMAIL_UNIQUE_USERS_EMAIL_8e257f8a'], 'password' => \App\Support\Constants::VALIDATION_RULES['REQUIRED_STRING_MIN_8_dae56850'], 'role_id' => [\App\Support\Constants::VALIDATION_RULES['REQUIRED_1a77d416'], 'exists:roles,id', \Illuminate\Validation\Rule::in($allowedRoleIds)]]);
        $agent = \App\Models\User::create(['tenant_id' => auth()->user()->tenant_id, 'role_id' => $request->role_id, 'name' => $request->name, \App\Support\Constants::ENUM_EMAIL => $request->email, 'password' => \Illuminate\Support\Facades\Hash::make($request->password)]);
        \App\Models\AuditLog::log('agent.invited', $agent);
        // Notify the new team member
        $tenant = auth()->user()->tenant;
        if ($tenant->wantsNotification(\App\Support\Constants::ENUM_TEAM_MEMBER_INVITED)) {
            $roleName = \App\Models\Role::find($request->role_id)->name ?? \App\Support\Constants::ENUM_AGENT;
            $agent->notify(new \App\Notifications\TeamMemberInvited($tenant, $roleName));
        }
        return redirect()->route($request->routeIs('onboarding.invite') ? 'onboarding.index' : 'settings.index', $request->routeIs('onboarding.invite') ? ['step' => 2] : ['tab' => 'team'])->with('success', 'Team member added successfully.');
    }
}
