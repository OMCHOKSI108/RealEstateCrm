<?php

namespace App\Http\Controllers\Concerns\DealController;

trait UpdateOffer
{
    public function updateOffer(\Illuminate\Http\Request $request, \App\Models\DealOffer $offer)
    {
        $deal = \App\Models\Deal::findOrFail($offer->deal_id);
        $this->authorize(\App\Support\Constants::ENUM_UPDATE, $deal);
        $request->validate([\App\Support\Constants::ENUM_STATUS => \App\Support\Constants::VALIDATION_RULES['NULLABLE_IN__2c10d592'] . implode(',', array_keys(\App\Models\DealOffer::STATUSES)), 'counter_price' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_NUMERIC_MIN_0_cd2f5084'], \App\Support\Constants::ENUM_NOTES => \App\Support\Constants::VALIDATION_RULES['NULLABLE_STRING_c3ac9b46']]);
        $oldStatus = $offer->status;
        $offer->update($request->only([\App\Support\Constants::ENUM_STATUS, 'counter_price', \App\Support\Constants::ENUM_NOTES]));
        if ($oldStatus !== $offer->status) {
            \App\Models\Activity::create(['tenant_id' => auth()->user()->tenant_id, 'lead_id' => $deal->lead_id, 'deal_id' => $deal->id, 'agent_id' => auth()->id(), \App\Support\Constants::ENUM_TYPE => \App\Support\Constants::ENUM_NOTE, 'subject' => __('Offer status changed'), 'body' => __('Offer from :buyer changed from :old to :new', [\App\Support\Constants::ENUM_BUYER => $offer->buyer_name, 'old' => __(\App\Models\DealOffer::STATUSES[$oldStatus] ?? $oldStatus), \App\Support\Constants::ENUM_NEW => __(\App\Models\DealOffer::STATUSES[$offer->status] ?? $offer->status)]), 'logged_at' => now()]);
        }
        return response()->json(['success' => true, 'offer' => $offer->fresh()]);
    }
}
