<?php

namespace App\Services\Concerns\AiService;

trait ResolveProvider
{
    protected function resolveProvider(\App\Models\Tenant $tenant): \App\Services\AiProviders\AiProviderInterface
    {
        return self::createProvider($tenant->ai_provider, $tenant->ai_api_key, $tenant->ai_model, $tenant->ai_ollama_url, $tenant->ai_custom_url);
    }
}
