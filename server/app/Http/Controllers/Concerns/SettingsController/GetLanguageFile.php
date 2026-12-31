<?php

namespace App\Http\Controllers\Concerns\SettingsController;

trait GetLanguageFile
{
    /**
     * Return English keys merged with translations for a given locale.
     */
    public function getLanguageFile(\Illuminate\Http\Request $request, string $code)
    {
        try {
            return response()->json($this->languageFileService->get($code));
        } catch (\InvalidArgumentException $e) {
            return response()->json(['error' => $e->getMessage()], 422);
        } catch (\RuntimeException $e) {
            return response()->json(['error' => $e->getMessage()], 404);
        }
    }
}
