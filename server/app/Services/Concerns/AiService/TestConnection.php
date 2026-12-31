<?php

namespace App\Services\Concerns\AiService;

trait TestConnection
{
    public function testConnection(): bool
    {
        return $this->provider?->testConnection() ?? false;
    }
}
