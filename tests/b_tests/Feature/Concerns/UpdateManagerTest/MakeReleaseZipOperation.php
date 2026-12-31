<?php

namespace Tests\Feature\Concerns\UpdateManagerTest;

trait MakeReleaseZipOperation
{
    private function makeReleaseZip(string $version, array $files): string
    {
        $zipPath = $this->tempRoot . '/release-' . $version . '.zip';
        $zip = new \ZipArchive();
        $this->assertTrue($zip->open($zipPath, \ZipArchive::CREATE | \ZipArchive::OVERWRITE));
        $baseFiles = ['VERSION' => $version, 'server/artisan' => '#!/usr/bin/env php', 'server/bootstrap/app.php' => '<?php return [];', 'server/config/app.php' => '<?php return [];'];
        foreach (array_merge($baseFiles, $files) as $path => $contents) {
            $zip->addFromString('rrrgroupcrm/' . $path, $contents);
        }
        $zip->close();
        return $zipPath;
    }
}
