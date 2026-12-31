<?php

namespace App\Http\Controllers\Concerns\AiController;

trait ListModels
{
    /**
     * POST /ai/list-models
     * Fetch available models from the configured (or specified) provider.
     */
    public function listModels(\Illuminate\Http\Request $request)
    {
        $request->validate(['provider' => \App\Support\Constants::VALIDATION_RULES['REQUIRED_IN_OPENAI_ANTHROPIC_GEMINI_OLLAMA_CUSTOM_c73b2056'], 'api_key' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_STRING_c3ac9b46'], 'ollama_url' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_STRING_c3ac9b46'], 'custom_url' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_STRING_c3ac9b46']]);
        $tenant = auth()->user()->tenant;
        // Use provided values or fall back to saved tenant config
        $provider = $request->provider;
        $apiKey = $request->api_key ?: $tenant->ai_api_key;
        $ollamaUrl = $request->ollama_url ?: $tenant->ai_ollama_url;
        $customUrl = $request->custom_url ?: $tenant->ai_custom_url;
        try {
            $providerInstance = \App\Services\AiService::createProvider($provider, $apiKey, null, $ollamaUrl, $customUrl);
            $models = $providerInstance->listModels();
            return response()->json(['success' => true, 'models' => $models]);
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::warning('AI model listing failed', ['provider' => $provider, 'error' => $e->getMessage()]);
            return response()->json(['success' => false, 'models' => [], 'error' => __('Could not fetch models. Check your API key and provider URL.')]);
        }
    }
}
