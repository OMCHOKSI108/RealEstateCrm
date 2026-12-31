<?php

namespace App\Services\Concerns\UpdateManagerService;

trait SchemaReady
{
    public function schemaReady(): bool
    {
        try {
            return \Illuminate\Support\Facades\Schema::hasTable('system_updates') && \Illuminate\Support\Facades\Schema::hasTable('system_snapshots') && \Illuminate\Support\Facades\Schema::hasColumns('system_updates', ['snapshot_archive_path', 'snapshot_manifest_path', 'snapshot_created_at', 'restored_at', 'restore_summary', 'restore_error_message']) && \Illuminate\Support\Facades\Schema::hasColumns('system_snapshots', ['snapshot_archive_path', 'snapshot_manifest_path', 'backup_filename', 'restored_at']);
        } catch (\Throwable) {
            return false;
        }
    }
}
