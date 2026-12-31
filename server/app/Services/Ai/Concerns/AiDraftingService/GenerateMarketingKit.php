<?php

namespace App\Services\Ai\Concerns\AiDraftingService;

trait GenerateMarketingKit
{
    public function generateMarketingKit(\App\Models\Deal $deal): array
    {
        $deal->load(['lead.property']);
        $property = $deal->lead?->property;
        $context = "Deal: {$deal->title}\n";
        $context .= "Contract Price: " . $this->fmt($deal->contract_price ?? 0) . "\n";
        if ($property) {
            $context .= "Address: {$property->address}, {$property->city}, {$property->state} {$property->zip_code}\n";
            $context .= "Type: " . ucwords(str_replace('_', ' ', $property->property_type ?? 'residential')) . "\n";
            $context .= "Beds: " . ($property->bedrooms ?? 'N/A') . ", Baths: " . ($property->bathrooms ?? 'N/A') . "\n";
            $context .= "Sq Ft: " . ($property->square_footage ?? 'N/A') . "\n";
            $context .= "Year Built: " . ($property->year_built ?? 'N/A') . "\n";
            $context .= "Lot Size: " . ($property->lot_size ?? 'N/A') . "\n";
        }
        $system = "You are a real estate marketing copywriter. Generate professional marketing content based on the property data provided. Output ONLY the requested content — no introductions, headers, or commentary.";
        $sections = ['property_description' => "Write a compelling property listing description (150-200 words). Highlight key features and lifestyle benefits.\n\nProperty:\n{$context}", 'social_caption' => "Write a social media caption for Instagram/Facebook (under 200 characters). Include relevant hashtags.\n\nProperty:\n{$context}", 'flyer_copy' => "Write flyer body copy (100-150 words). Punchy, scannable, highlight top 5 features.\n\nProperty:\n{$context}", 'open_house_blurb' => "Write an open house invitation blurb (80-100 words). Include excitement and urgency.\n\nProperty:\n{$context}", 'email_blast' => "Write an email body for a property blast (150-200 words). Professional, warm, with clear call to action.\n\nProperty:\n{$context}"];
        $results = [];
        foreach ($sections as $key => $prompt) {
            try {
                $results[$key] = $this->provider->chat($system, $prompt);
            } catch (\Exception $e) {
                $results[$key] = 'Error generating content: ' . $e->getMessage();
            }
        }
        return $results;
    }
}
