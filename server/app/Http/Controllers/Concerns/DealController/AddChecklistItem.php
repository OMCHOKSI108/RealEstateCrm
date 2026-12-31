<?php

namespace App\Http\Controllers\Concerns\DealController;

trait AddChecklistItem
{
    public function addChecklistItem(\Illuminate\Http\Request $request, \App\Models\Deal $deal)
    {
        $this->authorize(\App\Support\Constants::ENUM_UPDATE, $deal);
        $request->validate([\App\Support\Constants::ENUM_LABEL => \App\Support\Constants::VALIDATION_RULES['REQUIRED_STRING_MAX_255_ba32e1bf'], 'deadline' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_DATE_089bf9a6']]);
        $maxOrder = $deal->checklistItems()->max(\App\Support\Constants::ENUM_SORT_ORDER) ?? 0;
        $item = \App\Models\TransactionChecklist::create(['tenant_id' => auth()->user()->tenant_id, 'deal_id' => $deal->id, \App\Support\Constants::ENUM_ITEM_KEY => 'custom_' . time(), \App\Support\Constants::ENUM_LABEL => $request->label, 'deadline' => $request->deadline, \App\Support\Constants::ENUM_SORT_ORDER => $maxOrder + 1]);
        return response()->json(['success' => true, 'item' => $item]);
    }
}
