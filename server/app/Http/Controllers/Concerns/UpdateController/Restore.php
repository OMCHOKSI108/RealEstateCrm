<?php

namespace App\Http\Controllers\Concerns\UpdateController;

trait Restore
{
    public function restore(\Illuminate\Http\Request $request, \App\Models\SystemUpdate $update, \App\Services\UpdateManagerService $updates)
    {
        try {
            $restored = $updates->restoreSnapshot($update);
            \App\Models\AuditLog::log('system.update_snapshot_restored', $restored, null, ['version_from' => $restored->version_from, 'version_to' => $restored->version_to, 'backup_filename' => $restored->backup_filename, 'snapshot_created_at' => optional($restored->snapshot_created_at)?->toIso8601String()]);
            return $this->respond($request, "Restored the recovery snapshot captured before {$restored->version_to}. Data created after that snapshot time was replaced.");
        } catch (\Throwable $exception) {
            return $this->respond($request, $exception->getMessage(), 'error');
        }
    }
}
