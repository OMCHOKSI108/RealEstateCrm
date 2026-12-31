<?php

namespace Tests\Feature\Concerns\UpdateManagerTest;

trait UploadedZipOperation
{
    private function uploadedZip(string $path): \Illuminate\Http\UploadedFile
    {
        return new \Illuminate\Http\UploadedFile($path, basename($path), 'application/zip', null, true);
    }
}
