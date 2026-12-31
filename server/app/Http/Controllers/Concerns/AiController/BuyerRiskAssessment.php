<?php

namespace App\Http\Controllers\Concerns\AiController;

trait BuyerRiskAssessment
{
    // ── Buyer Risk Assessment ──────────────────────
    public function buyerRiskAssessment(\Illuminate\Http\Request $request)
    {
        $request->validate(['buyer_id' => \App\Support\Constants::VALIDATION_RULES['REQUIRED_INTEGER_9f6679f3']]);
        $ai = $this->ai();
        if (!$ai->isAvailable()) {
            return response()->json(['error' => 'AI is not configured.'], 422);
        }
        $buyer = \App\Models\Buyer::with('transactions', 'dealMatches')->findOrFail($request->buyer_id);
        $this->authorize('view', $buyer);
        $buyerData = ['name' => $buyer->full_name, 'company' => $buyer->company ?? 'N/A', \App\Support\Constants::ENUM_EMAIL => $buyer->email ?? 'N/A', 'phone' => $buyer->phone ?? 'N/A', 'max_purchase_price' => \Fmt::currency($buyer->max_purchase_price ?? 0), 'preferred_property_types' => $buyer->preferred_property_types ?? [], 'preferred_states' => $buyer->preferred_states ?? [], 'preferred_zip_codes' => $buyer->preferred_zip_codes ?? [], 'pof_verified' => $buyer->pof_verified ? 'Yes (verified ' . ($buyer->pof_verified_at?->format('M d, Y') ?? '') . ')' : 'No', 'pof_amount' => $buyer->pof_amount ? \Fmt::currency($buyer->pof_amount) : 'N/A', 'buyer_score' => $buyer->buyer_score ?? 'N/A', 'total_purchases' => $buyer->total_purchases ?? 0, 'avg_close_days' => $buyer->avg_close_days ?? 'N/A', 'last_purchase_at' => $buyer->last_purchase_at?->format('M d, Y') ?? 'Never', 'deal_matches' => $buyer->dealMatches->count(), 'interested_responses' => $buyer->dealMatches->where('response', \App\Support\Constants::ENUM_INTERESTED)->count(), 'transaction_count' => $buyer->transactions->count(), 'transaction_total' => \Fmt::currency($buyer->transactions->sum('purchase_price'))];
        return $this->runAiRequest(function () use ($ai, $buyer, $buyerData) {
            $assessment = $ai->assessBuyerRisk($buyerData);
            \App\Models\AiLog::record('buyer_risk', $assessment, ['model_type' => \App\Models\Buyer::class, 'model_id' => $buyer->id, 'prompt_summary' => "Buyer risk assessment for {$buyer->full_name}"]);
            return ['assessment' => $assessment];
        });
    }
}
