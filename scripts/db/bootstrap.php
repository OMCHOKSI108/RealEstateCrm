<?php

function bootSchemaDocumentation(): array
{
    $root = dirname(__DIR__, 2);
    require $root.'/server/vendor/autoload.php';
    $temporary = sys_get_temp_dir().'/insulacrm-schema-'.getmypid();
    $environment = [
        'APP_ENV' => 'testing', 'APP_KEY' => 'base64:AAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAA=',
        'DB_CONNECTION' => 'sqlite', 'DB_DATABASE' => ':memory:', 'DB_URL' => '',
        'CACHE_STORE' => 'array', 'SESSION_DRIVER' => 'array', 'QUEUE_CONNECTION' => 'sync',
        'LARAVEL_STORAGE_PATH' => $temporary, 'APP_CONFIG_CACHE' => $temporary.'/config.php',
    ];
    foreach ($environment as $key => $value) {
        $_ENV[$key] = $_SERVER[$key] = $value;
        putenv($key.'='.$value);
    }
    foreach (['logs', 'framework/cache/data', 'framework/views', 'framework/sessions'] as $directory) {
        if (!is_dir($temporary.'/'.$directory)) {
            mkdir($temporary.'/'.$directory, 0775, true);
        }
    }
    register_shutdown_function(static fn () => (new Illuminate\Filesystem\Filesystem)->deleteDirectory($temporary));
    $app = require $root.'/server/bootstrap/app.php';
    $app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
    config(['database.default' => 'sqlite', 'database.connections.sqlite.database' => ':memory:', 'database.connections.sqlite.url' => null]);
    Illuminate\Support\Facades\DB::purge('sqlite');
    return [$root, $app];
}
