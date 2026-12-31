<?php

namespace App\Http\Controllers\Concerns\SettingsController;

trait UpdateAiSettings
{
    /**
     * Update AI configuration settings.
     */
    public function updateAiSettings(\Illuminate\Http\Request $request)
    {
        $request->validate(['ai_provider' => \App\Support\Constants::VALIDATION_RULES['REQUIRED_IN_OPENAI_ANTHROPIC_GEMINI_OLLAMA_CUSTOM_c73b2056'], 'ai_api_key' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_STRING_MAX_500_5d9eacde'], 'ai_model' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_STRING_MAX_100_6e98003c'], 'ai_model_manual' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_STRING_MAX_100_6e98003c'], 'ai_ollama_url' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_STRING_MAX_255_ce922edf'], 'ai_custom_url' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_STRING_MAX_255_ce922edf']]);
        $tenant = auth()->user()->tenant;
        // Use whichever model field was active (dropdown or manual input)
        $model = $request->ai_model ?: ($request->ai_model_manual ?: null);
        $data = ['ai_provider' => $request->ai_provider, 'ai_model' => $model, 'ai_ollama_url' => $request->ai_ollama_url ?: null, 'ai_custom_url' => $request->ai_custom_url ?: null, 'ai_enabled' => true];
        // Only update API key if provided (don't clear existing key on empty submit)
        if ($request->filled('ai_api_key')) {
            $data['ai_api_key'] = $request->ai_api_key;
        }
        $tenant->update($data);
        \App\Models\AuditLog::log('settings.ai_updated', $tenant);
        return redirect()->route('settings.index', ['tab' => 'ai'])->with('success', 'AI settings updated.');
    }
}
