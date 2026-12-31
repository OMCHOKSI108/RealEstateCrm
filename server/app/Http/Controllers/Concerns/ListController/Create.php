<?php

namespace App\Http\Controllers\Concerns\ListController;

trait Create
{
    /**
     * Show the import form with file upload, list name, type select, and column mapping.
     */
    public function create()
    {
        return view('lists.create');
    }
}
