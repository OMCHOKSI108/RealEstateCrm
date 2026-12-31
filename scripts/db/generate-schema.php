<?php

require __DIR__.'/bootstrap.php';
[$root, $app] = bootSchemaDocumentation();
require __DIR__.'/SchemaRecorder.php';
require __DIR__.'/RecordedBlueprint.php';
require __DIR__.'/render-schema.php';

$recorder = new Insula\Documentation\SchemaRecorder;
$builder = Illuminate\Support\Facades\DB::connection()->getSchemaBuilder();
$builder->blueprintResolver(Closure::fromCallable([$recorder, 'capture']));
$app->instance('db.schema', $builder);
$status = Illuminate\Support\Facades\Artisan::call('migrate', ['--force' => true]);
if ($status !== 0) {
    fwrite(STDERR, Illuminate\Support\Facades\Artisan::output());
    exit($status);
}
$files = [];
foreach (new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root.'/database/migrations')) as $file) {
    if ($file->isFile() && $file->getExtension() === 'php') {
        $files[] = $file->getPathname();
    }
}
$files[] = $root.'/shared-constants/constants.json';
$files[] = $root.'/server/composer.lock';
sort($files);
$hash = hash_init('sha256');
foreach ($files as $file) {
    hash_update($hash, substr($file, strlen($root) + 1)."\0".file_get_contents($file));
}
$declarations = $recorder->declaredColumns();
if (!$declarations) {
    throw new RuntimeException('No migration declarations were recorded.');
}
$markdown = renderSchema(hash_final($hash), $declarations);
$markdown .= "\n## Driver-specific migration definitions\n\n";
$markdown .= "The following migration source records engine-specific changes not represented by the SQLite replay.\n\n";
foreach ($files as $file) {
    if (str_ends_with($file, '.php') && str_contains(file_get_contents($file), 'getDriverName')) {
        $markdown .= '### `'.substr($file, strlen($root) + 1).'`'."\n\n```php\n".file_get_contents($file)."\n```\n\n";
    }
}
$output = $argv[1] ?? $root.'/docs/database.md';
if (file_put_contents($output, $markdown) === false) {
    fwrite(STDERR, 'Could not write database documentation: '.$output."\n");
    exit(1);
}
echo 'Database documentation generated from all migrations.', "\n";
