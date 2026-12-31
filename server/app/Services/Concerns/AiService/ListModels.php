<?php

namespace App\Services\Concerns\AiService;

trait ListModels
{
    public function listModels(): array
    {
        return $this->provider?->listModels() ?? [];
    }
}
