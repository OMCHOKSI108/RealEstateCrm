<?php

namespace App\Services\Concerns\AiService;

trait DraftDocumentContent
{
    public function draftDocumentContent(string $templateType, string $prompt, ?array $dealContext = null): string
    {
        return $this->insights()->draftDocumentContent($templateType, $prompt, $dealContext);
    }
}
