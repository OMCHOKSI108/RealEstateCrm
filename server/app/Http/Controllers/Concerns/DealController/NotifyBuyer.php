<?php

namespace App\Http\Controllers\Concerns\DealController;

trait NotifyBuyer
{
    public function notifyBuyer(\App\Models\Deal $deal, \App\Models\DealBuyerMatch $match)
    {
        $this->authorize('notifyBuyer', $deal);
        $match->update(['notified_at' => now()]);
        event(new \App\Events\BuyerNotified($match->buyer, $deal));
        \App\Facades\Hooks::doAction('buyer.notified', $match->buyer, $deal);
        return redirect()->back()->with('success', 'Buyer notified successfully.');
    }
}
