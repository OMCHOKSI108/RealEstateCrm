<?php

namespace App\Http\Controllers\Concerns\DealController;

trait RemoveChecklistItem
{
    public function removeChecklistItem(\App\Models\TransactionChecklist $item)
    {
        $deal = \App\Models\Deal::findOrFail($item->deal_id);
        $this->authorize(\App\Support\Constants::ENUM_UPDATE, $deal);
        $item->delete();
        return response()->json(['success' => true]);
    }
}
