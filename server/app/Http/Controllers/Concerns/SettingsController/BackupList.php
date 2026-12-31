<?php

namespace App\Http\Controllers\Concerns\SettingsController;

trait BackupList
{
    public function backupList()
    {
        return response()->json(['backups' => $this->backupService->list()]);
    }
}
