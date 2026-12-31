<?php

namespace App\Http\Controllers\Concerns\SettingsController;

trait ToggleAgent
{
    public function toggleAgent(\App\Models\User $user)
    {
        $this->authorize('manageTeamMember', $user);
        $user->update(['is_active' => !$user->is_active]);
        \App\Models\AuditLog::log('agent.toggled', $user);
        return redirect()->route('settings.index', ['tab' => 'team'])->with('success', 'Agent status updated.');
    }
}
