<?php

return [
    'install_root' => env('UPDATE_MANAGER_INSTALL_ROOT', dirname(base_path())),
    'staging_root' => env('UPDATE_MANAGER_STAGING_ROOT', storage_path('app/updates/staging')),
    'log_root' => env('UPDATE_MANAGER_LOG_ROOT', storage_path('app/updates/logs')),
    'snapshot_root' => env('UPDATE_MANAGER_SNAPSHOT_ROOT', storage_path('app/updates/snapshots')),
    'max_upload_kb' => (int) env('UPDATE_MANAGER_MAX_UPLOAD_KB', 512000),
    'root_files' => [
        '.dockerignore', '.env.example', '.gitattributes', '.gitignore', '.editorconfig',
        'README.md', 'AGENTS.md', 'CLAUDE.md', 'LICENSE', 'VERSION',
    ],
    'directories' => ['client', 'server', 'infrastructure', 'database', 'shared-constants', 'docs', 'scripts'],
    'protected_paths' => ['.env', 'server/plugins', 'server/public/storage', 'server/storage', 'infrastructure/.env', 'infrastructure/.aws'],
];
