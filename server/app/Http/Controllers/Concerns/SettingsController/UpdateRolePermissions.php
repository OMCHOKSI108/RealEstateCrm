<?php

namespace App\Http\Controllers\Concerns\SettingsController;

trait UpdateRolePermissions
{
    /**
     * Update permissions for a role.
     */
    public function updateRolePermissions(\Illuminate\Http\Request $request, \App\Models\Role $role)
    {
        $request->validate(['permissions' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_ARRAY_e31aef79'], 'permissions.*' => 'exists:permissions,id']);
        // Cannot modify admin system role permissions
        if ($role->is_system && $role->name === \App\Support\Constants::ENUM_ADMIN) {
            return redirect()->route('settings.roles')->with('error', __('Cannot modify admin role permissions.'));
        }
        $role->permissions()->sync($request->permissions ?? []);
        \App\Models\AuditLog::log('role.permissions_updated', $role);
        return redirect()->route('settings.roles', ['role' => $role->id])->with('success', __('Permissions updated for :role.', ['role' => $role->display_name]));
    }
}
