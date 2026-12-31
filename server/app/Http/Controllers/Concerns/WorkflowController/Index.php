<?php

namespace App\Http\Controllers\Concerns\WorkflowController;

trait Index
{
    /**
     * List all workflows with step count and run stats.
     */
    public function index()
    {
        $workflows = \App\Models\Workflow::withCount('steps')->latest()->get();
        return view('workflows.index', compact('workflows'));
    }
}
