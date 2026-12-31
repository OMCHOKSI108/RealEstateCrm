<?php

namespace App\Http\Controllers\Concerns\SettingsController;

trait Roles
{
    /**
     * Display the Roles & Permissions management page.
     */
    public function roles(\Illuminate\Http\Request $request)
    {
        $tenant = auth()->user()->tenant;
        $roles = \App\Models\Role::where(function ($q) use ($tenant) {
            $q->where('is_system', true)->orWhere('tenant_id', $tenant->id);
        })->with('permissions', 'users')->get();
        $permissions = \App\Models\Permission::orderBy('group')->orderBy('display_name')->get();
        $permissionGroups = $permissions->groupBy('group');
        // If a role is selected for editing, load it
        $selectedRole = null;
        if ($request->has('role')) {
            $selectedRole = $roles->firstWhere('id', $request->role);
        }
        return view('settings.roles', compact(\App\Support\Constants::ENUM_ROLES, 'permissions', 'permissionGroups', 'selectedRole'));
    }
}
