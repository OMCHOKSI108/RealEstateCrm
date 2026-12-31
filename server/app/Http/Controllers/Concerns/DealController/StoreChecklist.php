<?php

namespace App\Http\Controllers\Concerns\DealController;

trait StoreChecklist
{
    // ── Transaction Checklist ─────────────────────────────
    public function storeChecklist(\App\Models\Deal $deal)
    {
        $this->authorize(\App\Support\Constants::ENUM_UPDATE, $deal);
        if ($deal->checklistItems()->count() > 0) {
            return response()->json(['message' => __('Checklist already exists.')], 422);
        }
        foreach (\App\Models\TransactionChecklist::DEFAULT_ITEMS as $item) {
            \App\Models\TransactionChecklist::create(['tenant_id' => auth()->user()->tenant_id, 'deal_id' => $deal->id, ...$item]);
        }
        return redirect()->back()->with('success', __('Transaction checklist created.'));
    }
}
