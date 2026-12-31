<?php

namespace App\Http\Controllers\Concerns\AiController;

trait PortalDescription
{
    // ── Portal Property Description ──────────────────────
    public function portalDescription(\Illuminate\Http\Request $request)
    {
        $request->validate(['property_id' => \App\Support\Constants::VALIDATION_RULES['REQUIRED_1a77d416']]);
        $ai = $this->ai();
        if (!$ai->isAvailable()) {
            return response()->json(['error' => 'AI is not configured.'], 422);
        }
        if ($request->property_id === 'first_portal') {
            $tenant = auth()->user()->tenant;
            $inventoryStages = \App\Services\BusinessModeService::isRealEstate() ? [\App\Support\Constants::ENUM_ACTIVE_LISTING, \App\Support\Constants::ENUM_SHOWING, \App\Support\Constants::ENUM_OFFER_RECEIVED] : [\App\Support\Constants::ENUM_DISPOSITIONS, \App\Support\Constants::ENUM_ASSIGNED];
            $dealLeadIds = \App\Models\Deal::whereIn('stage', $inventoryStages)->pluck('lead_id');
            $property = \App\Models\Property::whereIn('lead_id', $dealLeadIds)->first();
            if (!$property) {
                $stageNames = implode(' or ', $inventoryStages);
                return response()->json(['error' => __("No portal properties available. Add deals in the {$stageNames} stage first.")], 422);
            }
        } else {
            $property = \App\Models\Property::findOrFail((int) $request->property_id);
        }
        $this->authorize('view', $property);
        return $this->runAiRequest(function () use ($ai, $property) {
            $description = $ai->generatePortalDescription($property);
            \App\Models\AiLog::record('portal_description', $description, ['model_type' => \App\Models\Property::class, 'model_id' => $property->id, 'prompt_summary' => "Portal description for {$property->address}"]);
            return ['description' => $description, 'property_address' => $property->address];
        });
    }
}
