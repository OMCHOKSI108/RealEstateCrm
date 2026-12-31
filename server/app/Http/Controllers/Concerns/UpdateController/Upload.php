<?php

namespace App\Http\Controllers\Concerns\UpdateController;

trait Upload
{
    public function upload(\Illuminate\Http\Request $request, \App\Services\UpdateManagerService $updates)
    {
        $request->validate(['release_zip' => \App\Support\Constants::VALIDATION_RULES['REQUIRED_FILE_MIMES_ZIP_MAX__7c31f044'] . config('update-manager.max_upload_kb', 512000)]);
        $tenant = $request->user()->tenant;
        try {
            $update = $updates->prepareUpload($request->file('release_zip'), $tenant->id, $request->user()->id);
            \App\Models\AuditLog::log('system.update_prepared', $update, null, ['version_from' => $update->version_from, 'version_to' => $update->version_to]);
            return $this->respond($request, "Prepared update {$update->version_to}. Review the warnings, then apply it when ready.");
        } catch (\Throwable $exception) {
            return $this->respond($request, $exception->getMessage(), 'error');
        }
    }
}
