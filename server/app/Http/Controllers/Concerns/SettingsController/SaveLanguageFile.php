<?php

namespace App\Http\Controllers\Concerns\SettingsController;

trait SaveLanguageFile
{
    /**
     * Save updated translations for a given locale.
     */
    public function saveLanguageFile(\Illuminate\Http\Request $request, string $code)
    {
        $request->validate(['translations' => \App\Support\Constants::VALIDATION_RULES['REQUIRED_ARRAY_bb8db8f4']]);
        try {
            $this->languageFileService->save($code, $request->translations);
            return response()->json(['success' => true, 'message' => 'Language file saved.']);
        } catch (\InvalidArgumentException $e) {
            return response()->json(['error' => $e->getMessage()], 422);
        }
    }
}
