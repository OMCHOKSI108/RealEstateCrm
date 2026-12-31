<?php

namespace App\Services\Ai\Concerns\AiInsightService;

trait GenerateWeeklyDigest
{
    public function generateWeeklyDigest(array $kpiData): string
    {
        $context = '';
        foreach ($kpiData as $key => $value) {
            $context .= ucwords(str_replace('_', ' ', $key)) . ": {$value}\n";
        }
        $system = "You are a " . self::modeLabel() . " operations analyst. Summarize the CRM performance data. Highlight: 1) Key wins, 2) Areas of concern, 3) Top 3 action items for the team. Be concise, use bullet points. Output ONLY the digest - no preamble.";
        return $this->provider->chat($system, "CRM Performance Data:\n{$context}\n\nGenerate the weekly digest:");
    }
}
