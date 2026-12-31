<?php

namespace App\Http\Controllers\Concerns\ListController;

trait Destroy
{
    /**
     * Delete a list and its pivot entries.
     */
    public function destroy(\App\Models\LeadList $leadList)
    {
        $leadList->leads()->detach();
        $leadList->delete();
        return redirect()->route('lists.index')->with('success', 'List deleted successfully.');
    }
}
