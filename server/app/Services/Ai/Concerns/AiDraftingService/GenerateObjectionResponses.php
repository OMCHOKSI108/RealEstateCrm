<?php

namespace App\Services\Ai\Concerns\AiDraftingService;

trait GenerateObjectionResponses
{
    public function generateObjectionResponses(\App\Models\Lead $lead, ?string $specificObjection = null): string
    {
        $lead->load([\App\Support\Constants::ENUM_PROPERTY, 'activities']);
        $prompt = $this->buildLeadContext($lead) . "\n\n";
        $prompt .= $specificObjection ? "The seller said: \"{$specificObjection}\"\n\nProvide 3 response options for this specific objection:" : "Generate the top 5 most likely objections this seller would raise, with 2-3 response options each:";
        $system = "You are a " . self::modeLabel() . " sales trainer. Based on the lead's profile and history, provide objection handling scripts. For each objection: state the objection, then provide 2-3 response options (empathetic, direct, value-based). Tailor responses to the seller's specific situation. Output ONLY the responses - no preamble.";
        return $this->provider->chat($system, $prompt, ['max_tokens' => 2000]);
    }
}
