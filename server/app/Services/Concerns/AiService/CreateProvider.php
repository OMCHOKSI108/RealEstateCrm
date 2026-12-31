<?php

namespace App\Services\Concerns\AiService;

trait CreateProvider
{
    public static function createProvider(string $provider, ?string $apiKey, ?string $model, ?string $ollamaUrl, ?string $customUrl): \App\Services\AiProviders\AiProviderInterface
    {
        return match ($provider) {
            \App\Support\Constants::ENUM_OPENAI => new \App\Services\AiProviders\OpenAiProvider($apiKey ?? '', $model ?: 'gpt-4o-mini'),
            \App\Support\Constants::ENUM_ANTHROPIC => new \App\Services\AiProviders\AnthropicProvider($apiKey ?? '', $model ?: 'claude-sonnet-4-6'),
            \App\Support\Constants::ENUM_GEMINI => new \App\Services\AiProviders\GeminiProvider($apiKey ?? '', $model ?: 'gemini-2.5-flash'),
            \App\Support\Constants::ENUM_OLLAMA => new \App\Services\AiProviders\OllamaProvider($ollamaUrl ?: 'http://localhost:11434', $model ?: 'llama3.1'),
            \App\Support\Constants::ENUM_CUSTOM => new \App\Services\AiProviders\CustomOpenAiProvider($apiKey ?? '', $model ?: '', $customUrl ?: 'http://localhost:1234'),
            default => throw new \RuntimeException("Unknown AI provider: {$provider}"),
        };
    }
}
