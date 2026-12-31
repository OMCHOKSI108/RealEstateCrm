<?php

namespace App\Http\Controllers\Concerns\DealController;

trait StoreOffer
{
    // ── Offer Management ──────────────────────────────────
    public function storeOffer(\Illuminate\Http\Request $request, \App\Models\Deal $deal)
    {
        $this->authorize(\App\Support\Constants::ENUM_UPDATE, $deal);
        $request->validate(['buyer_name' => \App\Support\Constants::VALIDATION_RULES['REQUIRED_STRING_MAX_255_ba32e1bf'], 'buyer_agent_name' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_STRING_MAX_255_ce922edf'], 'buyer_agent_phone' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_STRING_MAX_50_64d39b69'], 'buyer_agent_email' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_EMAIL_MAX_255_883521c1'], 'offer_price' => \App\Support\Constants::VALIDATION_RULES['REQUIRED_NUMERIC_MIN_0_d716793c'], 'earnest_money' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_NUMERIC_MIN_0_cd2f5084'], 'financing_type' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_IN__2c10d592'] . implode(',', array_keys(\App\Models\DealOffer::FINANCING_TYPES)), 'contingencies' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_ARRAY_e31aef79'], 'contingencies.*' => 'string', 'expiration_date' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_DATE_089bf9a6'], \App\Support\Constants::ENUM_NOTES => \App\Support\Constants::VALIDATION_RULES['NULLABLE_STRING_c3ac9b46']]);
        $offer = \App\Models\DealOffer::create(['tenant_id' => auth()->user()->tenant_id, 'deal_id' => $deal->id, ...$request->only(['buyer_name', 'buyer_agent_name', 'buyer_agent_phone', 'buyer_agent_email', 'offer_price', 'earnest_money', 'financing_type', 'contingencies', 'expiration_date', \App\Support\Constants::ENUM_NOTES])]);
        \App\Models\Activity::create(['tenant_id' => auth()->user()->tenant_id, 'lead_id' => $deal->lead_id, 'deal_id' => $deal->id, 'agent_id' => auth()->id(), \App\Support\Constants::ENUM_TYPE => \App\Support\Constants::ENUM_NOTE, 'subject' => __('Offer received'), 'body' => __(':buyer offered :price', [\App\Support\Constants::ENUM_BUYER => $request->buyer_name, 'price' => '$' . number_format($request->offer_price, 2)]), 'logged_at' => now()]);
        return redirect()->back()->with('success', __('Offer recorded successfully.'));
    }
}
