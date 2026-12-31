<?php

namespace App\Http\Controllers\Concerns\SettingsController;

trait UploadLanguageFile
{
    /**
     * Upload a new language JSON file.
     */
    public function uploadLanguageFile(\Illuminate\Http\Request $request)
    {
        $request->validate(['language_file' => \App\Support\Constants::VALIDATION_RULES['REQUIRED_FILE_MIMES_JSON_TXT_MAX_2048_391f336f']]);
        try {
            $this->languageFileService->upload($request->file('language_file'));
            return response()->json(['success' => true, 'message' => 'Language file uploaded successfully.']);
        } catch (\InvalidArgumentException $e) {
            return response()->json(['error' => $e->getMessage()], 422);
        }
    }
}
