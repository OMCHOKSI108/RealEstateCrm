<?php

namespace App\Console\Commands\Concerns\BackupDatabase;

trait FinalizeBackup
{
    protected function finalizeBackup(string $filepath, string $filename, string $backupDir): int
    {
        // Compress if gzip is available
        $gzFilepath = $filepath . '.gz';
        if (function_exists('gzopen')) {
            $gz = gzopen($gzFilepath, 'wb9');
            $fp = fopen($filepath, 'rb');
            while (!feof($fp)) {
                gzwrite($gz, fread($fp, 524288));
            }
            fclose($fp);
            gzclose($gz);
            unlink($filepath);
            $filepath = $gzFilepath;
            $filename .= '.gz';
        }
        $size = $this->formatBytes(filesize($filepath));
        $this->info("Backup created: {$filename} ({$size})");
        // Prune old backups
        $keep = (int) $this->option('keep');
        if ($keep > 0) {
            $this->pruneBackups($backupDir, $keep);
        }
        return \Illuminate\Console\Command::SUCCESS;
    }
}
