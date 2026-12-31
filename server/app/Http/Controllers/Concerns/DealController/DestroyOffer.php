<?php

namespace App\Http\Controllers\Concerns\DealController;

trait DestroyOffer
{
    public function destroyOffer(\App\Models\DealOffer $offer)
    {
        $deal = \App\Models\Deal::findOrFail($offer->deal_id);
        $this->authorize(\App\Support\Constants::ENUM_UPDATE, $deal);
        $offer->delete();
        return response()->json(['success' => true]);
    }
}
