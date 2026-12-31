<?php

namespace App\Http\Controllers\Concerns\BuyerController;

trait Edit
{
    /**
     * Show the form for editing the specified buyer.
     */
    public function edit(\App\Models\Buyer $buyer)
    {
        $this->authorize(\App\Support\Constants::ENUM_UPDATE, $buyer);
        return view('buyers.edit', compact(\App\Support\Constants::ENUM_BUYER));
    }
}
