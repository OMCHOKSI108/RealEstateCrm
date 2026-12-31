<?php

namespace App\Http\Controllers\Concerns\BuyerController;

trait Create
{
    /**
     * Show the form for creating a new buyer.
     */
    public function create()
    {
        $this->authorize('create', \App\Models\Buyer::class);
        $agents = \App\Models\User::where('tenant_id', auth()->user()->tenant_id)->get();
        return view('buyers.create', compact('agents'));
    }
}
