<?php

namespace App\Http\Controllers\Concerns\WorkflowController;

trait Update
{
    /**
     * Update workflow details.
     */
    public function update(\Illuminate\Http\Request $request, \App\Models\Workflow $workflow)
    {
        $data = $request->validate(['name' => \App\Support\Constants::VALIDATION_RULES['REQUIRED_STRING_MAX_255_ba32e1bf'], 'description' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_STRING_MAX_1000_388e0f3e'], 'trigger_type' => \App\Support\Constants::VALIDATION_RULES['REQUIRED_STRING_IN__ef4757b9'] . implode(',', array_keys(\App\Models\Workflow::triggerTypes())), 'trigger_config' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_ARRAY_e31aef79'], 'trigger_config.status' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_STRING_c3ac9b46'], 'trigger_config.stage' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_STRING_c3ac9b46'], 'trigger_config.threshold' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_INTEGER_MIN_1_MAX_100_e8a1742f']]);
        $workflow->update(['name' => $data['name'], 'description' => $data['description'] ?? null, 'trigger_type' => $data['trigger_type'], 'trigger_config' => $data['trigger_config'] ?? []]);
        \App\Models\AuditLog::log('workflow.updated', $workflow);
        return redirect()->route('workflows.edit', $workflow)->with('success', __('Workflow updated successfully.'));
    }
}
