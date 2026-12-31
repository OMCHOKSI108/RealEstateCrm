<?php

namespace App\Http\Controllers\Concerns\WorkflowController;

trait Templates
{
    public function templates()
    {
        $templates = \App\Services\WorkflowTemplateService::getTemplates();
        return response()->json($templates);
    }
}
