<?php

namespace App\Http\Controllers\Concerns\ListController;

trait SaveMappingAction
{
    /**
     * Save a column mapping for reuse.
     */
    public function saveMappingAction(\Illuminate\Http\Request $request)
    {
        $request->validate(['name' => \App\Support\Constants::VALIDATION_RULES['REQUIRED_STRING_MAX_100_83e3706e'], 'column_mapping' => \App\Support\Constants::VALIDATION_RULES['REQUIRED_ARRAY_bb8db8f4'], 'column_mapping.*' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_STRING_MAX_255_ce922edf']]);
        $mapping = \App\Models\SavedMapping::create(['tenant_id' => auth()->user()->tenant_id, 'name' => $request->name, 'column_mapping' => $request->column_mapping]);
        return response()->json($mapping, 201);
    }
}
