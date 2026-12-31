<?php

namespace App\Http\Controllers\Concerns\WorkflowController;

trait CreateFromTemplate
{
    public function createFromTemplate(\Illuminate\Http\Request $request)
    {
        $request->validate(['template_key' => \App\Support\Constants::VALIDATION_RULES['REQUIRED_STRING_6c2acdf0']]);
        $templates = \App\Services\WorkflowTemplateService::getTemplates();
        if (!isset($templates[$request->template_key])) {
            return response()->json(['error' => __('Template not found.')], 404);
        }
        $template = $templates[$request->template_key];
        $workflow = \App\Models\Workflow::create(['tenant_id' => auth()->user()->tenant_id, 'name' => $template['name'], 'description' => $template['description'] ?? null, 'trigger_type' => $template['trigger_type'], 'trigger_config' => $template['trigger_config'] ?? null, 'is_active' => false]);
        foreach ($template['steps'] as $step) {
            \App\Models\WorkflowStep::create(['workflow_id' => $workflow->id, \App\Support\Constants::ENUM_TYPE => $step[\App\Support\Constants::ENUM_TYPE], 'config' => $step['config'], 'position' => $step['position']]);
        }
        return response()->json(['success' => true, 'redirect' => route('workflows.edit', $workflow)]);
    }
}
