<?php

namespace App\Http\Controllers\Concerns\SettingsController;

trait GetLanguages
{
    /**
     * Return a list of all language files with metadata.
     */
    public function getLanguages()
    {
        return response()->json(['languages' => $this->languageFileService->list()]);
    }
}
