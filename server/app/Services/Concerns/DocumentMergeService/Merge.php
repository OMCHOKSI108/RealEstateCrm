<?php

namespace App\Services\Concerns\DocumentMergeService;

trait Merge
{
    /**
     * Replace all {{merge.field}} placeholders with actual values from the deal.
     */
    public function merge(string $template, \App\Models\Deal $deal): string
    {
        // Eager load relationships
        $deal->loadMissing(['lead.property', 'tenant']);
        // Resolve the best buyer match for the deal
        $buyerMatch = $deal->buyerMatches()->with(\App\Support\Constants::ENUM_BUYER)->orderByDesc('match_score')->first();
        $buyer = $buyerMatch?->buyer;
        $tenant = $deal->tenant ?? auth()->user()?->tenant;
        $lead = $deal->lead;
        $property = $lead?->property;
        // Build the merge data map
        $data = $this->buildMergeData($deal, $lead, $property, $buyer, $tenant);
        // Replace all {{field}} placeholders
        return preg_replace_callback('/\{\{([a-z_.]+)\}\}/', function ($matches) use ($data) {
            $field = $matches[1];
            return $data[$field] ?? '';
        }, $template);
    }
}
