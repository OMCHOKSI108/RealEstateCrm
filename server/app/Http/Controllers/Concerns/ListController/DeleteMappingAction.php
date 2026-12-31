<?php

namespace App\Http\Controllers\Concerns\ListController;

trait DeleteMappingAction
{
    /**
     * Delete a saved column mapping.
     */
    public function deleteMappingAction(\App\Models\SavedMapping $mapping)
    {
        if (!auth()->user()->isAdmin()) {
            abort(403);
        }
        $mapping->delete();
        return response()->json(['success' => true]);
    }
}
