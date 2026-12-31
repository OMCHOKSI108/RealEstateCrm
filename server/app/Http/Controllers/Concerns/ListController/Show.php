<?php

namespace App\Http\Controllers\Concerns\ListController;

trait Show
{
    /**
     * Show a single list with its leads.
     */
    public function show(\App\Models\LeadList $leadList)
    {
        $leadList->load('leads.agent');
        return view('lists.show', compact('leadList'));
    }
}
