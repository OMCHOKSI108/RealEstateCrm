<?php

namespace App\Http\Controllers\Concerns\DealController;

trait Show
{
    public function show(\App\Models\Deal $deal)
    {
        $this->authorize('view', $deal);
        $deal->load(['lead.property', \App\Support\Constants::ENUM_AGENT, 'documents', 'buyerMatches.buyer', 'activities.agent']);
        if (\App\Services\BusinessModeService::isRealEstate()) {
            $deal->load(['offers', 'checklistItems']);
        }
        if (request()->ajax()) {
            return response()->json($deal);
        }
        return view('deals.show', compact(\App\Support\Constants::ENUM_DEAL));
    }
}
