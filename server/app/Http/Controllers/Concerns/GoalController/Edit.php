<?php

namespace App\Http\Controllers\Concerns\GoalController;

trait Edit
{
    /**
     * Show the form for editing a goal.
     */
    public function edit(\App\Models\Goal $goal)
    {
        $user = auth()->user();
        if (!$user->isAdmin()) {
            abort(403);
        }
        $agents = \App\Models\User::where('tenant_id', $user->tenant_id)->where('is_active', true)->get();
        return view('goals.edit', compact('goal', 'agents'));
    }
}
