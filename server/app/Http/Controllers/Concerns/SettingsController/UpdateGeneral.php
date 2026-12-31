<?php

namespace App\Http\Controllers\Concerns\SettingsController;

trait UpdateGeneral
{
    public function updateGeneral(\App\Http\Requests\GeneralSettingsRequest $request)
    {
        $tenant = auth()->user()->tenant;
        $data = $request->only(['timezone', 'currency', 'date_format', 'country', 'measurement_system', 'locale', 'theme_color']);
        if ($request->has('name')) {
            $data['branding_name'] = $request->validated('name');
            if ($data['branding_name'] !== null) {
                $data['name'] = $data['branding_name'];
            }
        }
        if ($request->hasFile('logo')) {
            $path = $request->file('logo')->store('logos', 'public');
            if ($path === false) {
                return back()->withInput()->withErrors(['logo' => __('The logo could not be saved. Check the storage permissions and try again.')]);
            }
            $data['logo_path'] = $path;
        }
        $tenant->update($data);
        \App\Models\AuditLog::log('settings.updated', $tenant);
        return redirect()->route('settings.index', ['tab' => 'general'])->with('success', 'Settings updated.');
    }
}
