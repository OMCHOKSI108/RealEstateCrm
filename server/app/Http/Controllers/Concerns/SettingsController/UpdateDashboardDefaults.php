<?php

namespace App\Http\Controllers\Concerns\SettingsController;

trait UpdateDashboardDefaults
{
    public function updateDashboardDefaults(\Illuminate\Http\Request $request)
    {
        $request->validate(['defaults' => \App\Support\Constants::VALIDATION_RULES['REQUIRED_ARRAY_bb8db8f4'], 'defaults.*' => 'array', 'defaults.*.*' => 'string|in:' . implode(',', array_keys(\App\Services\DashboardWidgetService::WIDGETS))]);
        // Only accept known role names as keys
        $validRoles = \App\Models\Role::pluck('name')->all();
        $widgetKeys = array_keys(\App\Services\DashboardWidgetService::WIDGETS);
        $sanitized = [];
        foreach ($request->defaults as $role => $widgets) {
            if (in_array($role, $validRoles) && is_array($widgets)) {
                $sanitized[$role] = array_values(array_intersect($widgets, $widgetKeys));
            }
        }
        $tenant = auth()->user()->tenant;
        $tenant->default_dashboard_widgets = $sanitized;
        $tenant->save();
        return response()->json(['success' => true]);
    }
}
