<?php

namespace App\Http\Controllers\Concerns\SettingsController;

trait DestroyCustomField
{
    /**
     * Delete a custom field definition.
     */
    public function destroyCustomField(\App\Models\CustomFieldDefinition $customField)
    {
        if ($customField->tenant_id !== auth()->user()->tenant_id) {
            abort(403);
        }
        $customField->delete();
        \App\Models\AuditLog::log('settings.custom_field_deleted', auth()->user()->tenant);
        return redirect()->route('settings.index', ['tab' => 'custom-fields'])->with('success', __('Custom field removed.'));
    }
}
