<?php

namespace App\Http\Controllers\Concerns\SettingsController;

trait DeleteRole
{
    /**
     * Delete a custom role.
     */
    public function deleteRole(\App\Models\Role $role)
    {
        if ($role->is_system) {
            return redirect()->route('settings.roles')->with('error', __('Cannot delete system roles.'));
        }
        if ($role->users()->count() > 0) {
            return redirect()->route('settings.roles')->with('error', __('Cannot delete a role that has users assigned. Reassign users first.'));
        }
        $role->permissions()->detach();
        $role->delete();
        \App\Models\AuditLog::log('role.deleted', $role);
        return redirect()->route('settings.roles')->with('success', __('Role deleted.'));
    }
}
