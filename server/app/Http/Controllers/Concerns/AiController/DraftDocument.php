<?php

namespace App\Http\Controllers\Concerns\AiController;

trait DraftDocument
{
    // ── Document AI Draft ──────────────────────
    public function draftDocument(\Illuminate\Http\Request $request)
    {
        $request->validate(['template_type' => \App\Support\Constants::VALIDATION_RULES['REQUIRED_STRING_MAX_50_e9844b20'], 'prompt' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_STRING_MAX_2000_9168dca6'], 'deal_id' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_INTEGER_7cdf1990']]);
        $ai = $this->ai();
        if (!$ai->isAvailable()) {
            return response()->json(['error' => 'AI is not configured.'], 422);
        }
        $dealContext = null;
        if ($request->deal_id) {
            $deal = \App\Models\Deal::with('lead.property')->findOrFail($request->deal_id);
            $this->authorize('view', $deal);
            $dealContext = ['deal_title' => $deal->title, 'deal_stage' => $deal->stage, 'contract_price' => \Fmt::currency($deal->contract_price ?? 0), \App\Services\BusinessModeService::isRealEstate() ? 'commission' : 'assignment_fee' => \Fmt::currency(\App\Services\BusinessModeService::isRealEstate() ? $deal->total_commission ?? 0 : $deal->assignment_fee ?? 0), 'closing_date' => $deal->closing_date?->format('M d, Y') ?? 'TBD'];
            if ($deal->lead) {
                $dealContext['seller_name'] = $deal->lead->full_name;
            }
            if ($deal->lead?->property) {
                $dealContext['property_address'] = $deal->lead->property->full_address;
            }
        }
        return $this->runAiRequest(function () use ($ai, $request, $dealContext) {
            $content = $ai->draftDocumentContent($request->template_type, $request->prompt ?? '', $dealContext);
            \App\Models\AiLog::record('document_draft', $content, ['prompt_summary' => "Document draft: {$request->template_type}"]);
            return ['content' => $content];
        });
    }
}
