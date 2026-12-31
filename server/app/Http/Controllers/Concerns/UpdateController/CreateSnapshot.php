<?php

namespace App\Http\Controllers\Concerns\UpdateController;

trait CreateSnapshot
{
    public function createSnapshot(\Illuminate\Http\Request $request, \App\Services\UpdateManagerService $updates)
    {
        $request->validate([\App\Support\Constants::ENUM_LABEL => \App\Support\Constants::VALIDATION_RULES['NULLABLE_STRING_MAX_120_2f3cd9b5']]);
        $tenant = $request->user()->tenant;
        try {
            $snapshot = $updates->createManualSnapshot($tenant->id, $request->user()->id, $request->string(\App\Support\Constants::ENUM_LABEL)->toString());
            if ($request->expectsJson()) {
                return $this->streamSnapshotProgress($snapshot, $updates);
            }
            $finalSnapshot = $updates->processManualSnapshot($snapshot);
            \App\Models\AuditLog::log('system.snapshot_created', $finalSnapshot, null, ['version' => $finalSnapshot->version, 'backup_filename' => $finalSnapshot->backup_filename]);
            return $this->respond($request, 'Manual recovery snapshot created successfully.');
        } catch (\Throwable $exception) {
            return $this->respond($request, $exception->getMessage(), 'error');
        }
    }
}
