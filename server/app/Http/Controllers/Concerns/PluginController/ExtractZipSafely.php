<?php

namespace App\Http\Controllers\Concerns\PluginController;

trait ExtractZipSafely
{
    /**
     * Extract a ZIP archive while rejecting absolute paths and traversal entries.
     */
    private function extractZipSafely(\ZipArchive $zip, string $destination): bool
    {
        \Illuminate\Support\Facades\File::makeDirectory($destination, 0755, true, true);
        $destinationRoot = rtrim(str_replace('\\', '/', realpath($destination) ?: $destination), '/');
        for ($i = 0; $i < $zip->numFiles; $i++) {
            $entry = $zip->statIndex($i);
            if (!$entry || empty($entry['name'])) {
                return false;
            }
            $entryName = str_replace('\\', '/', $entry['name']);
            $normalized = trim($entryName, '/');
            if ($normalized === '') {
                continue;
            }
            $segments = array_filter(explode('/', $normalized), fn($segment) => $segment !== '.');
            if (str_starts_with($entryName, '/') || preg_match('/^[A-Za-z]:\//', $entryName) || in_array('..', $segments, true)) {
                \Illuminate\Support\Facades\Log::warning('Rejected plugin archive entry', ['entry' => $entryName]);
                return false;
            }
            $targetPath = $destinationRoot . '/' . implode('/', $segments);
            $targetDir = dirname($targetPath);
            if (!str_starts_with(str_replace('\\', '/', $targetPath), $destinationRoot . '/')) {
                \Illuminate\Support\Facades\Log::warning('Rejected plugin archive entry outside destination', ['entry' => $entryName]);
                return false;
            }
            if (str_ends_with($entryName, '/')) {
                \Illuminate\Support\Facades\File::makeDirectory($targetPath, 0755, true, true);
                continue;
            }
            \Illuminate\Support\Facades\File::makeDirectory($targetDir, 0755, true, true);
            $stream = $zip->getStream($entry['name']);
            if ($stream === false) {
                return false;
            }
            $contents = stream_get_contents($stream);
            fclose($stream);
            if ($contents === false) {
                return false;
            }
            file_put_contents($targetPath, $contents);
        }
        return true;
    }
}
