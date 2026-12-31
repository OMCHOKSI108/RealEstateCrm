<?php

namespace App\Http\Controllers\Concerns\GoalController;

trait Create
{
    /**
     * Show the form for creating a new goal.
     */
    public function create()
    {
        $user = auth()->user();
        if (!$user->isAdmin()) {
            abort(403);
        }
        $agents = \App\Models\User::where('tenant_id', $user->tenant_id)->where('is_active', true)->get();
        return view('goals.create', compact('agents'));
    }
}
