<?php

namespace App\Http\Controllers\Concerns\SettingsController;

trait CreateRole
{
    /**
     * Create a new custom role.
     */
    public function createRole(\Illuminate\Http\Request $request)
    {
        $request->validate(['display_name' => \App\Support\Constants::VALIDATION_RULES['REQUIRED_STRING_MAX_100_83e3706e']]);
        // Auto-generate slug from display name
        $name = \Illuminate\Support\Str::snake(\Illuminate\Support\Str::ascii($request->display_name));
        $name = preg_replace('/[^a-z0-9_]/', '', $name);
        if (empty($name)) {
            $name = 'custom_role';
        }
        // Ensure uniqueness
        $baseName = $name;
        $counter = 1;
        while (\App\Models\Role::where('name', $name)->exists()) {
            $name = $baseName . '_' . $counter++;
        }
        $role = \App\Models\Role::create(['name' => $name, 'display_name' => $request->display_name, 'is_system' => false, 'tenant_id' => auth()->user()->tenant_id]);
        \App\Models\AuditLog::log('role.created', $role);
        return redirect()->route('settings.roles', ['role' => $role->id])->with('success', __('Role created. Now assign permissions below.'));
    }
}
