<?php

namespace App\Http\Controllers\Concerns\AiController;

trait LeadBriefing
{
    // ── Auto-Briefings (cached) ──────────────────────────────
    public function leadBriefing(\Illuminate\Http\Request $request)
    {
        $request->validate(['lead_id' => \App\Support\Constants::VALIDATION_RULES['REQUIRED_INTEGER_9f6679f3']]);
        if (!auth()->user()->tenant->ai_briefings_enabled) {
            return response()->json(['error' => \App\Support\Constants::ENUM_DISABLED], 422);
        }
        $ai = $this->ai();
        if (!$ai->isAvailable()) {
            return response()->json(['error' => 'AI is not configured.'], 422);
        }
        $lead = \App\Models\Lead::with([\App\Support\Constants::ENUM_DEALS, \App\Support\Constants::ENUM_PROPERTY])->findOrFail($request->lead_id);
        $this->authorize('view', $lead);
        $cacheKey = "tenant." . auth()->user()->tenant_id . ".briefing.lead.{$lead->id}";
        if (!$request->has('refresh')) {
            $cached = \Illuminate\Support\Facades\Cache::get($cacheKey);
            if ($cached && is_array($cached)) {
                return response()->json(['success' => true, 'briefing' => $cached['briefing'], 'links' => $cached['links'] ?? [], 'cached' => true]);
            }
        }
        return $this->runAiRequest(function () use ($ai, $lead, $cacheKey) {
            $briefing = $ai->leadBriefing($lead);
            $links = [];
            foreach ($lead->deals as $deal) {
                $links[] = [\App\Support\Constants::ENUM_TYPE => \App\Support\Constants::ENUM_DEAL, \App\Support\Constants::ENUM_LABEL => $deal->title, 'stage' => \App\Models\Deal::stageLabel($deal->stage), 'url' => url("/pipeline/{$deal->id}"), 'price' => $deal->contract_price];
            }
            if ($lead->property) {
                $p = $lead->property;
                $pricePayload = \App\Services\BusinessModeService::isRealEstate() ? [\App\Support\Constants::ENUM_LIST_PRICE => $p->list_price] : ['arv' => $p->after_repair_value];
                $links[] = array_merge([\App\Support\Constants::ENUM_TYPE => \App\Support\Constants::ENUM_PROPERTY, \App\Support\Constants::ENUM_LABEL => $p->address . ($p->city ? ", {$p->city}" : ''), 'url' => url("/leads/{$lead->id}#property-details")], $pricePayload);
            }
            $data = ['briefing' => $briefing, 'links' => $links];
            \Illuminate\Support\Facades\Cache::put($cacheKey, $data, now()->addHours(3));
            return $data + ['cached' => false];
        });
    }
}
