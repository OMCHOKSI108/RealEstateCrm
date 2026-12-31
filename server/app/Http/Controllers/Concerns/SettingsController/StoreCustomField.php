<?php

namespace App\Http\Controllers\Concerns\SettingsController;

trait StoreCustomField
{
    /**
     * Store a new custom field definition.
     */
    public function storeCustomField(\Illuminate\Http\Request $request)
    {
        $request->validate(['name' => \App\Support\Constants::VALIDATION_RULES['REQUIRED_STRING_MAX_100_83e3706e'], 'entity_type' => \App\Support\Constants::VALIDATION_RULES['REQUIRED_IN_LEAD_a5c96270'], 'field_type' => \App\Support\Constants::VALIDATION_RULES['REQUIRED_IN_TEXT_TEXTAREA_NUMBER_DATE_SELECT_CHECKBOX_39dfae5d'], 'options' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_STRING_MAX_1000_388e0f3e'], \App\Support\Constants::VALIDATION_RULES['REQUIRED_1a77d416'] => \App\Support\Constants::VALIDATION_RULES['NULLABLE_BOOLEAN_b2af22e6']]);
        $tenant = auth()->user()->tenant;
        $slug = str_replace(' ', '_', strtolower(trim($request->name)));
        $slug = preg_replace('/[^a-z0-9_]/', '', $slug);
        if (\App\Models\CustomFieldDefinition::withoutGlobalScopes()->where('tenant_id', $tenant->id)->where('entity_type', $request->entity_type)->where('slug', $slug)->exists()) {
            return redirect()->route('settings.index', ['tab' => 'custom-fields'])->with('error', __('A custom field with this name already exists.'));
        }
        $options = null;
        if ($request->field_type === \App\Support\Constants::ENUM_SELECT && $request->filled('options')) {
            $options = array_map('trim', explode(',', $request->options));
            $options = array_values(array_filter($options));
        }
        $maxOrder = \App\Models\CustomFieldDefinition::withoutGlobalScopes()->where('tenant_id', $tenant->id)->where('entity_type', $request->entity_type)->max(\App\Support\Constants::ENUM_SORT_ORDER) ?? 0;
        \App\Models\CustomFieldDefinition::create(['tenant_id' => $tenant->id, 'entity_type' => $request->entity_type, 'name' => trim($request->name), 'slug' => $slug, 'field_type' => $request->field_type, 'options' => $options, \App\Support\Constants::VALIDATION_RULES['REQUIRED_1a77d416'] => $request->boolean(\App\Support\Constants::VALIDATION_RULES['REQUIRED_1a77d416']), \App\Support\Constants::ENUM_SORT_ORDER => $maxOrder + 1]);
        \App\Models\AuditLog::log('settings.custom_field_created', $tenant);
        return redirect()->route('settings.index', ['tab' => 'custom-fields'])->with('success', __('Custom field created.'));
    }
}
