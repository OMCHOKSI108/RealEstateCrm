<?php

namespace App\Http\Controllers\Concerns\DealController;

trait UpdateChecklistItem
{
    public function updateChecklistItem(\Illuminate\Http\Request $request, \App\Models\TransactionChecklist $item)
    {
        $deal = \App\Models\Deal::findOrFail($item->deal_id);
        $this->authorize(\App\Support\Constants::ENUM_UPDATE, $deal);
        $request->validate([\App\Support\Constants::ENUM_STATUS => \App\Support\Constants::VALIDATION_RULES['NULLABLE_IN__2c10d592'] . implode(',', array_keys(\App\Models\TransactionChecklist::STATUSES)), 'deadline' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_DATE_089bf9a6'], \App\Support\Constants::ENUM_NOTES => \App\Support\Constants::VALIDATION_RULES['NULLABLE_STRING_c3ac9b46']]);
        $data = $request->only([\App\Support\Constants::ENUM_STATUS, 'deadline', \App\Support\Constants::ENUM_NOTES]);
        if (($data[\App\Support\Constants::ENUM_STATUS] ?? null) === \App\Support\Constants::ENUM_COMPLETED && !$item->completed_at) {
            $data['completed_at'] = now();
        }
        if (($data[\App\Support\Constants::ENUM_STATUS] ?? null) !== \App\Support\Constants::ENUM_COMPLETED) {
            $data['completed_at'] = null;
        }
        $item->update($data);
        return response()->json(['success' => true, 'item' => $item->fresh()]);
    }
}
