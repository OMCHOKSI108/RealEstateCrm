<?php

namespace App\Services\Concerns\UpdateManagerService;

trait AddDirectoryToZip
{
    private function addDirectoryToZip(\ZipArchive $zip, string $sourceDirectory, string $archiveDirectory): void
    {
        $archiveDirectory = trim(str_replace('\\', '/', $archiveDirectory), '/');
        $zip->addEmptyDir($archiveDirectory);
        foreach (\Illuminate\Support\Facades\File::allDirectories($sourceDirectory) as $directory) {
            $relativeDirectory = ltrim(\Illuminate\Support\Str::after($directory, $sourceDirectory), DIRECTORY_SEPARATOR);
            if ($relativeDirectory === '') {
                continue;
            }
            $nestedArchiveDirectory = trim($archiveDirectory . '/' . str_replace('\\', '/', $relativeDirectory), '/');
            $logicalDirectory = rtrim(\Illuminate\Support\Str::after($nestedArchiveDirectory, 'rrrgroupcrm/'), '/');
            if ($logicalDirectory !== '' && $this->isProtectedPath($logicalDirectory)) {
                continue;
            }
            $zip->addEmptyDir($nestedArchiveDirectory);
        }
        foreach (\Illuminate\Support\Facades\File::allFiles($sourceDirectory, true) as $file) {
            $relativePath = ltrim(\Illuminate\Support\Str::after($file->getPathname(), $sourceDirectory), DIRECTORY_SEPARATOR);
            $archivePath = trim($archiveDirectory . '/' . str_replace('\\', '/', $relativePath), '/');
            $logicalPath = \Illuminate\Support\Str::after($archivePath, 'rrrgroupcrm/');
            if ($this->isProtectedPath($logicalPath)) {
                continue;
            }
            if (method_exists($file, 'isLink') && $file->isLink()) {
                continue;
            }
            $realPath = $file->getRealPath();
            if ($realPath === false || !is_file($realPath)) {
                continue;
            }
            $zip->addFile($realPath, $archivePath);
        }
    }
}
