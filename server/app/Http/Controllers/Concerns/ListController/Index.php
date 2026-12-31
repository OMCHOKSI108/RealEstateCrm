<?php

namespace App\Http\Controllers\Concerns\ListController;

trait Index
{
    /**
     * Display all lists with name, type, record count, and import date.
     */
    public function index()
    {
        $lists = \App\Models\LeadList::withCount(\App\Support\Constants::ENUM_LEADS)->latest('imported_at')->get();
        return view('lists.index', compact('lists'));
    }
}
