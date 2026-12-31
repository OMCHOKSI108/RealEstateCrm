<?php

namespace App\Services\Ai\Concerns\AiDraftingService;

trait GenerateBuyerCriteria
{
    public function generateBuyerCriteria(array $data): string
    {
        $context = '';
        foreach ($data as $key => $value) {
            if (is_array($value)) {
                $value = implode(', ', $value);
            }
            $context .= ucwords(str_replace('_', ' ', $key)) . ": " . ($value ?: 'N/A') . "\n";
        }
        $system = "You are a " . self::modeLabel() . " CRM assistant. Based on the buyer's information, write a concise buyer profile summary for the Notes field. Include: investment strategy, ideal deal profile, any concerns or requirements, and recommended approach for deal matching. 100-150 words. Output ONLY the notes - no preamble.";
        return $this->provider->chat($system, $context . "\nWrite buyer profile notes:", ['temperature' => 0.5, 'max_tokens' => 500]);
    }
}
