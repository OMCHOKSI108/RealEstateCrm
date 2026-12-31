<?php

namespace App\Services\Ai\Concerns\AiInsightService;

trait DraftDocumentContent
{
    /**
     * Draft document content from a prompt/context.
     */
    public function draftDocumentContent(string $templateType, string $prompt, ?array $dealContext = null): string
    {
        $contextText = '';
        if ($dealContext) {
            foreach ($dealContext as $key => $value) {
                $contextText .= ucwords(str_replace('_', ' ', $key)) . ": {$value}\n";
            }
        }
        $system = "You are a real estate contract and document drafting specialist. Generate professional document content for a {$templateType}. The content should be formal, legally-oriented (but include a disclaimer that it is not legal advice), and ready to use in a " . self::modeLabel() . " context.\n\nFormat the output as clean HTML suitable for a document template. Use <h3> for section headers, <p> for paragraphs, <ul>/<li> for lists. Include merge field placeholders using {{field_name}} syntax where appropriate (e.g., {{buyer_name}}, {{seller_name}}, {{property_address}}, {{purchase_price}}, {{closing_date}}).\n\nOutput ONLY the HTML content — no explanations, no markdown code fences.";
        $userPrompt = "Document type: {$templateType}\n";
        if ($prompt) {
            $userPrompt .= "Instructions: {$prompt}\n";
        }
        if ($contextText) {
            $userPrompt .= "\nDeal context:\n{$contextText}\n";
        }
        $userPrompt .= "\nGenerate the document content:";
        return $this->provider->chat($system, $userPrompt, ['temperature' => 0.3, 'max_tokens' => 3000]);
    }
}
