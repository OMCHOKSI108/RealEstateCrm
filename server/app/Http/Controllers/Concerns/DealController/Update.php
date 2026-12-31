<?php

namespace App\Http\Controllers\Concerns\DealController;

trait Update
{
    public function update(\App\Http\Requests\DealRequest $request, \App\Models\Deal $deal)
    {
        $this->authorize(\App\Support\Constants::ENUM_UPDATE, $deal);
        $deal->update($request->validated());
        // Recalculate due_diligence_end_date if relevant fields changed
        if ($deal->contract_date && $deal->inspection_period_days > 0 && $deal->stage === \App\Support\Constants::ENUM_UNDER_CONTRACT) {
            $deal->update(['due_diligence_end_date' => $deal->contract_date->copy()->addDays($deal->inspection_period_days)]);
        }
        return response()->json(['success' => true, \App\Support\Constants::ENUM_DEAL => $deal->fresh()]);
    }
}
