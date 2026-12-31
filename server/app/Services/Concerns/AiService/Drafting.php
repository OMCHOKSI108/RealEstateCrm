<?php

namespace App\Services\Concerns\AiService;

trait Drafting
{
    private function drafting(): \App\Services\Ai\AiDraftingService
    {
        if (!$this->provider) {
            throw new \RuntimeException('AI provider is not configured.');
        }
        return $this->draftingService ??= new \App\Services\Ai\AiDraftingService($this->tenant, $this->provider);
    }
}
