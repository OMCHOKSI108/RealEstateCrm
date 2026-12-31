<?php

namespace App\Http\Controllers\Concerns\ListController;

trait SavedMappings
{
    /**
     * Get saved column mappings for the current tenant.
     */
    public function savedMappings()
    {
        $mappings = \App\Models\SavedMapping::orderBy('name')->get();
        return response()->json($mappings);
    }
}
