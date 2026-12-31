<?php

namespace App\Http\Controllers\Concerns\UpdateController;

trait Apply
{
    public function apply(\Illuminate\Http\Request $request, \App\Models\SystemUpdate $update, \App\Services\UpdateManagerService $updates)
    {
        try {
            $applied = $updates->applyPreparedUpdate($update);
            \App\Models\AuditLog::log('system.update_applied', $applied, null, ['version_from' => $applied->version_from, 'version_to' => $applied->version_to, 'backup_filename' => $applied->backup_filename]);
            return $this->respond($request, "Updated to {$applied->version_to}. Backup {$applied->backup_filename} was created before the patch.");
        } catch (\Throwable $exception) {
            return $this->respond($request, $exception->getMessage(), 'error');
        }
    }
}
