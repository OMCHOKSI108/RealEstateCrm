<?php

namespace App\Services\Concerns\UpdateManagerService;

trait CreateManualSnapshot
{
    public function createManualSnapshot(int $tenantId, ?int $userId = null, ?string $label = null): \App\Models\SystemSnapshot
    {
        $this->ensureSchemaReady();
        $this->ensureDirectories();
        $version = (string) config('app.version', '1.0.0');
        $snapshot = \App\Models\SystemSnapshot::create(['tenant_id' => $tenantId, 'user_id' => $userId, \App\Support\Constants::ENUM_LABEL => filled($label) ? trim($label) : null, 'version' => $version, \App\Support\Constants::ENUM_STATUS => \App\Support\Constants::ENUM_CREATING, 'summary' => 'Queued manual recovery snapshot. Waiting for background processing to begin.']);
        return $snapshot->fresh();
    }
}
