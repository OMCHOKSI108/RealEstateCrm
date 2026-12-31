<?php

namespace App\Services\Concerns\AiService;

trait IsAvailable
{
    public function isAvailable(): bool
    {
        return $this->provider !== null;
    }
}
