<?php

namespace App\Services\Ai\Concerns\AiInsightService;

trait RouteLead
{
    public function routeLead(\App\Models\Lead $lead, array $agentProfiles): ?int
    {
        $lead->load(\App\Support\Constants::ENUM_PROPERTY);
        $leadContext = "New Lead: {$lead->first_name} {$lead->last_name}\n";
        $leadContext .= "Source: {$lead->lead_source}\n";
        $leadContext .= "Temperature: " . ($lead->temperature ?? \App\Support\Constants::ENUM_UNKNOWN) . "\n";
        if ($lead->property) {
            $leadContext .= "Property: {$lead->property->address}, {$lead->property->city}\n";
            $leadContext .= "Type: " . ($lead->property->property_type ?? \App\Support\Constants::ENUM_UNKNOWN) . "\n";
        }
        $agentContext = collect($agentProfiles)->map(function ($a) {
            return "Agent #{$a['id']} {$a['name']} ({$a['role']}): {$a['active_leads']} active leads, {$a['closed_deals']} closed deals, {$a['activities_7d']} activities this week";
        })->implode("\n");
        $system = "You are a lead routing optimizer for a " . self::modeLabel() . " CRM. Given a new lead and the available agents with their workload, choose the best agent. Consider: workload balance (prefer agents with fewer active leads), agent engagement (recent activity), and role fit. Return ONLY a JSON object: {\"agent_id\": <integer>, \"reason\": \"one sentence\"}";
        $response = $this->provider->chat($system, "{$leadContext}\n\nAvailable Agents:\n{$agentContext}\n\nWhich agent should handle this lead?", ['temperature' => 0.2]);
        $parsed = $this->extractJsonObject($response, 'agent_id');
        if ($parsed && isset($parsed['agent_id'])) {
            $agentIds = collect($agentProfiles)->pluck('id')->toArray();
            $chosenId = (int) $parsed['agent_id'];
            if (in_array($chosenId, $agentIds, true)) {
                return $chosenId;
            }
        }
        return null;
    }
}
