<?php

namespace App\Http\Controllers\Concerns\UpdateController;

trait RestoreManualSnapshot
{
    public function restoreManualSnapshot(\Illuminate\Http\Request $request, \App\Models\SystemSnapshot $snapshot, \App\Services\UpdateManagerService $updates)
    {
        if ($request->expectsJson()) {
            return $this->streamRestoreProgress($snapshot, $updates);
        }
        try {
            $restored = $updates->restoreManualSnapshot($snapshot);
            \App\Models\AuditLog::log('system.snapshot_restored', $restored, null, ['version' => $restored->version, 'backup_filename' => $restored->backup_filename]);
            return $this->respond($request, 'Manual recovery snapshot restored. Changes created after that snapshot were replaced.');
        } catch (\Throwable $exception) {
            return $this->respond($request, $exception->getMessage(), 'error');
        }
    }
}
