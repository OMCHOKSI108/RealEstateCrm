<?php

namespace App\Http\Controllers\Concerns\GoalController;

trait Index
{
    /**
     * Display active goals with progress bars and pace indicators.
     */
    public function index()
    {
        $user = auth()->user();
        // Team goals (no user_id assigned)
        $teamGoals = \App\Models\Goal::whereNull('user_id')->where('is_active', true)->orderBy('end_date')->get();
        // Personal goals for the current user
        $myGoals = \App\Models\Goal::where('user_id', $user->id)->where('is_active', true)->orderBy('end_date')->get();
        // For admin: also show all user goals grouped
        $allUserGoals = collect();
        if ($user->isAdmin()) {
            $allUserGoals = \App\Models\Goal::whereNotNull('user_id')->where('is_active', true)->with(\App\Support\Constants::ENUM_USER)->orderBy('end_date')->get()->groupBy('user_id');
        }
        // Agents list for the create form (admin only)
        $agents = collect();
        if ($user->isAdmin()) {
            $agents = \App\Models\User::where('tenant_id', $user->tenant_id)->where('is_active', true)->get();
        }
        $aiEnabled = $user->tenant->ai_enabled ?? false;
        return view('goals.index', compact('teamGoals', 'myGoals', 'allUserGoals', 'agents', 'aiEnabled'));
    }
}
