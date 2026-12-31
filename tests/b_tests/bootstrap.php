<?php

require dirname(__DIR__, 2).'/server/vendor/autoload.php';

// Never run filesystem fakes, backup fixtures or installer markers in live storage.
$testStorage = sys_get_temp_dir().'/insulacrm-tests-'.getmypid();
$_ENV['LARAVEL_STORAGE_PATH'] = $_SERVER['LARAVEL_STORAGE_PATH'] = $testStorage;
foreach (['app/public', 'logs', 'framework/cache/data', 'framework/sessions', 'framework/views'] as $directory) {
    if (!is_dir($testStorage.'/'.$directory)) {
        mkdir($testStorage.'/'.$directory, 0775, true);
    }
}
register_shutdown_function(static function () use ($testStorage): void {
    (new Illuminate\Filesystem\Filesystem)->deleteDirectory($testStorage);
});
