<?php

namespace App\Http\Controllers\Concerns\SettingsController;

trait BackupDownload
{
    public function backupDownload(string $filename)
    {
        $filepath = $this->backupService->path($filename);
        if (!$filepath) {
            abort(404);
        }
        return response()->download($filepath);
    }
}
