<?php

namespace App\Console\Commands\Concerns\BackupDatabase;

trait PruneBackups
{
    protected function pruneBackups(string $dir, int $keep): void
    {
        $files = array_merge(glob($dir . DIRECTORY_SEPARATOR . 'backup-*.sql.gz') ?: [], glob($dir . DIRECTORY_SEPARATOR . 'backup-*.sql') ?: []);
        if (empty($files)) {
            return;
        }
        usort($files, fn($a, $b) => filemtime($b) - filemtime($a));
        $toDelete = array_slice($files, $keep);
        foreach ($toDelete as $file) {
            unlink($file);
            $this->line('Pruned old backup: ' . basename($file));
        }
        if (count($toDelete) > 0) {
            $this->info('Pruned ' . count($toDelete) . ' old backup(s).');
        }
    }
}
