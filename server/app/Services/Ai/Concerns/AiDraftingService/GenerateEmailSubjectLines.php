<?php

namespace App\Services\Ai\Concerns\AiDraftingService;

trait GenerateEmailSubjectLines
{
    public function generateEmailSubjectLines(\App\Models\Lead $lead, string $emailBody): array
    {
        $lead->load(\App\Support\Constants::ENUM_PROPERTY);
        $context = "Lead: {$lead->first_name} {$lead->last_name}\n";
        if ($lead->property) {
            $context .= "Property: {$lead->property->address}, {$lead->property->city}, {$lead->property->state}\n";
        }
        $context .= "\nEmail body preview:\n" . mb_substr($emailBody, 0, 500) . "\n";
        $system = "You are an email marketing expert for " . self::modeLabel() . ". Generate exactly 3 compelling email subject lines for the given email body. Each subject line should use a different style. Return ONLY a JSON array of objects: [{\"subject\": \"subject line text\", \"style\": \"direct\"}, {\"subject\": \"subject line text\", \"style\": \"curiosity\"}, {\"subject\": \"subject line text\", \"style\": \"urgency\"}]. The styles MUST be: direct, curiosity, urgency (one of each). Keep subject lines under 60 characters. No preamble, no explanation - ONLY the JSON.";
        $response = $this->provider->chat($system, $context . "\nGenerate 3 subject lines:", ['temperature' => 0.8, 'max_tokens' => 300]);
        $parsed = $this->extractJsonArray($response);
        if (is_array($parsed) && count($parsed) >= 1) {
            $validStyles = ['direct', 'curiosity', 'urgency'];
            return array_map(function ($item) use ($validStyles) {
                return ['subject' => $item['subject'] ?? 'Follow up on your property', 'style' => in_array($item['style'] ?? '', $validStyles, true) ? $item['style'] : 'direct'];
            }, array_slice($parsed, 0, 3));
        }
        return [['subject' => 'Could not generate subject lines', 'style' => 'direct']];
    }
}
