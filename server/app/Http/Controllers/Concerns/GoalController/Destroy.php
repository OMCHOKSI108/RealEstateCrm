<?php

namespace App\Http\Controllers\Concerns\GoalController;

trait Destroy
{
    /**
     * Delete a goal.
     */
    public function destroy(\App\Models\Goal $goal)
    {
        $user = auth()->user();
        if (!$user->isAdmin()) {
            abort(403);
        }
        $goal->delete();
        return redirect()->route('goals.index')->with('success', __('Goal deleted successfully.'));
    }
}
