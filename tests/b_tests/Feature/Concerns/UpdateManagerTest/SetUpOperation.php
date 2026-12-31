<?php

namespace Tests\Feature\Concerns\UpdateManagerTest;

trait SetUpOperation
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->tempRoot = storage_path('framework/testing/update-manager-' . uniqid());
        \Illuminate\Support\Facades\File::makeDirectory($this->tempRoot, 0755, true);
        config(['app.version' => '1.0.1', 'update-manager.install_root' => $this->tempRoot . '/install-root', 'update-manager.staging_root' => $this->tempRoot . '/staging', 'update-manager.log_root' => $this->tempRoot . '/logs', 'update-manager.snapshot_root' => $this->tempRoot . '/snapshots']);
        \Illuminate\Support\Facades\File::makeDirectory(config('update-manager.install_root'), 0755, true);
        \Illuminate\Support\Facades\File::makeDirectory(config('update-manager.install_root') . '/server/storage/app/public', 0755, true);
        \Illuminate\Support\Facades\File::makeDirectory(config('update-manager.install_root') . '/server/public', 0755, true);
        \Illuminate\Support\Facades\File::makeDirectory(config('update-manager.install_root') . '/server/plugins/custom-plugin', 0755, true);
        \Illuminate\Support\Facades\File::makeDirectory(config('update-manager.install_root') . '/server/app', 0755, true);
        \Illuminate\Support\Facades\File::put(config('update-manager.install_root') . '/.env', "APP_NAME=RRRGroupCRM\nAPP_KEY=base64:test\n");
        \Illuminate\Support\Facades\File::put(config('update-manager.install_root') . '/VERSION', '1.0.1');
        \Illuminate\Support\Facades\File::put(config('update-manager.install_root') . '/server/storage/app/public/data.txt', 'keep-me');
        \Illuminate\Support\Facades\File::put(config('update-manager.install_root') . '/server/plugins/custom-plugin/plugin.json', '{"name":"Custom"}');
        \Illuminate\Support\Facades\File::put(config('update-manager.install_root') . '/server/app/Existing.php', 'old-version');
    }
}
