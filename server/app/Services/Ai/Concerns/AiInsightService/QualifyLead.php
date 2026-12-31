<?php

namespace App\Services\Ai\Concerns\AiInsightService;

trait QualifyLead
{
    public function qualifyLead(\App\Models\Lead $lead, ?string $listType = null): array
    {
        $lead->load(\App\Support\Constants::ENUM_PROPERTY);
        $context = "Lead: {$lead->first_name} {$lead->last_name}\n";
        $context .= "Source: {$lead->lead_source}\n";
        if ($lead->notes) {
            $context .= "Notes: {$lead->notes}\n";
        }
        if ($listType) {
            $context .= "List Type: {$listType}\n";
        }
        if ($lead->property) {
            $property = $lead->property;
            $context .= "Property: {$property->address}, {$property->city}, {$property->state}\n";
            $context .= "Type: {$property->property_type}, Condition: " . ($property->condition ?? \App\Support\Constants::ENUM_UNKNOWN) . "\n";
            $markers = is_array($property->distress_markers) ? implode(', ', $property->distress_markers) : '';
            if ($markers) {
                $context .= "Distress: {$markers}\n";
            }
        }
        $system = "You are a lead qualification analyst for " . self::modeLabel() . ". Classify the lead based on available data. Return ONLY a JSON object: {\"temperature\": \"hot|warm|cold\", \"reasoning\": \"one sentence\"}. Classify as hot if multiple distress signals or urgency indicators. Cold if minimal info or low-intent source. Warm for everything else.";
        $response = $this->provider->chat($system, $context, ['temperature' => 0.2]);
        $parsed = $this->extractJsonObject($response, 'temperature');
        if ($parsed && in_array($parsed['temperature'] ?? '', [\App\Support\Constants::ENUM_HOT, \App\Support\Constants::ENUM_WARM, \App\Support\Constants::ENUM_COLD], true)) {
            return ['temperature' => $parsed['temperature'], 'reasoning' => $parsed['reasoning'] ?? ''];
        }
        return ['temperature' => \App\Support\Constants::ENUM_WARM, 'reasoning' => 'Could not parse AI response'];
    }
}
