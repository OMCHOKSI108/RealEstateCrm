<?php

namespace App\Http\Controllers\Concerns\SettingsController;

trait BackupCreate
{
    public function backupCreate()
    {
        if ($this->backupService->create()) {
            \App\Models\AuditLog::log('backup.created', auth()->user()->tenant);
            return response()->json(['success' => true, 'message' => __('Backup created successfully.'), 'backups' => $this->backupService->list()]);
        }
        return response()->json(['success' => false, 'message' => __('Backup failed. Check server logs for details.')], 500);
    }
}
