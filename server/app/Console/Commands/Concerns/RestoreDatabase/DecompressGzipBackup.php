<?php

namespace App\Console\Commands\Concerns\RestoreDatabase;

trait DecompressGzipBackup
{
    private function decompressGzipBackup(string $filepath): string
    {
        if (!function_exists('gzopen')) {
            throw new \RuntimeException('This PHP environment does not support gzip decompression. Enable zlib before restoring .sql.gz backups.');
        }
        $tempPath = storage_path('app/tmp/restore-' . uniqid() . '.sql');
        \Illuminate\Support\Facades\File::ensureDirectoryExists(dirname($tempPath));
        $source = gzopen($filepath, 'rb');
        if ($source === false) {
            throw new \RuntimeException('The gzip backup could not be opened for reading.');
        }
        $target = fopen($tempPath, 'wb');
        if ($target === false) {
            gzclose($source);
            throw new \RuntimeException('A temporary SQL file could not be created for restore.');
        }
        while (!gzeof($source)) {
            $chunk = gzread($source, 1024 * 1024);
            if ($chunk === false) {
                fclose($target);
                gzclose($source);
                @unlink($tempPath);
                throw new \RuntimeException('The gzip backup could not be decompressed.');
            }
            fwrite($target, $chunk);
        }
        fclose($target);
        gzclose($source);
        return $tempPath;
    }
}
