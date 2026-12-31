<?php

namespace App\Http\Controllers\Concerns\InstallController;

trait CreateInitialSnapshot
{
    public function createInitialSnapshot(\App\Services\UpdateManagerService $updateManager)
    {
        abort_unless(session()->has('installation_completed') && session()->has('installation_tenant_id'), 403);
        try {
            $admin = \App\Models\User::withoutGlobalScopes()->where('tenant_id', session('installation_tenant_id'))->where(\App\Support\Constants::ENUM_EMAIL, session('installation_admin_email'))->first();
            $snapshot = $updateManager->createManualSnapshot(tenantId: (int) session('installation_tenant_id'), userId: $admin?->id, label: 'Initial baseline after installation');
            $snapshot = $updateManager->processManualSnapshot($snapshot);
            return redirect()->route('install.complete')->with(['initial_snapshot_created' => true, 'initial_snapshot_summary' => $snapshot->summary, 'initial_snapshot_created_at' => optional($snapshot->created_at)?->toDayDateTimeString()]);
        } catch (\Throwable $exception) {
            return redirect()->route('install.complete')->withErrors(['snapshot' => $exception->getMessage()]);
        }
    }
}
