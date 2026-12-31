<?php

namespace App\Services\Ai\Concerns\AiDraftingService;

trait GeneratePropertyDescription
{
    public function generatePropertyDescription(\App\Models\Property $property): string
    {
        $isRE = \App\Services\BusinessModeService::isRealEstate();
        $system = $isRE ? "You are a real estate listing copywriter. Write a compelling property description for a residential listing. Highlight lifestyle appeal, neighborhood, condition, and key features that attract homebuyers. 150-200 words. Output ONLY the description - no headers, no labels, no preamble." : "You are a real estate investment copywriter. Write a compelling investor-focused property description. Highlight the investment opportunity: potential ROI, rehab scope, and key property features. 150-200 words. Output ONLY the description - no headers, no labels, no preamble.";
        $cta = $isRE ? "\n\nWrite the listing description:" : "\n\nWrite the investor property description:";
        return $this->provider->chat($system, $this->buildPropertyContext($property) . $cta);
    }
}
