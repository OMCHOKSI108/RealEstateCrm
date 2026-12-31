<?php

namespace App\Http\Controllers\Concerns\BuyerController;

trait Show
{
    /**
     * Display the specified buyer with deal matches.
     */
    public function show(\App\Models\Buyer $buyer)
    {
        $this->authorize('view', $buyer);
        $buyer->load(['dealMatches.deal.lead', 'transactions']);
        return view('buyers.show', compact(\App\Support\Constants::ENUM_BUYER));
    }
}
