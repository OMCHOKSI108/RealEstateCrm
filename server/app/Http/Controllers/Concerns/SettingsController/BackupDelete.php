<?php

namespace App\Http\Controllers\Concerns\SettingsController;

trait BackupDelete
{
    public function backupDelete(string $filename)
    {
        if (!$this->backupService->delete($filename)) {
            return response()->json(['success' => false, 'message' => __('File not found.')], 404);
        }
        \App\Models\AuditLog::log('backup.deleted', auth()->user()->tenant, ['file' => basename($filename)]);
        return response()->json(['success' => true, 'message' => __('Backup deleted.'), 'backups' => $this->backupService->list()]);
    }
}
