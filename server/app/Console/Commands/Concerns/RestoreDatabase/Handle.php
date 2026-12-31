<?php

namespace App\Console\Commands\Concerns\RestoreDatabase;

trait Handle
{
    public function handle(): int
    {
        $filename = $this->argument('filename');
        $filepath = storage_path('app/backups/' . $filename);
        if (!file_exists($filepath)) {
            $this->error("Backup file not found: {$filepath}");
            return \Illuminate\Console\Command::FAILURE;
        }
        $connection = config('database.default', 'pgsql');
        $db = config("database.connections.{$connection}", []);
        $database = $db['database'] ?? 'rrrgroupcrm';
        if (!$this->option('force')) {
            $this->warn("This will overwrite all data in the '{$database}' database.");
            if (!$this->confirm('Are you sure you want to continue?')) {
                $this->info('Restore cancelled.');
                return \Illuminate\Console\Command::SUCCESS;
            }
        }
        $this->info("Restoring from {$filename}...");
        $tempSqlPath = null;
        if (str_ends_with($filename, '.sql.gz')) {
            $tempSqlPath = $this->decompressGzipBackup($filepath);
            $importPath = $tempSqlPath;
        } elseif (str_ends_with($filename, '.sql')) {
            $importPath = $filepath;
        } else {
            $this->error('Unsupported file format. Use .sql or .sql.gz files.');
            return \Illuminate\Console\Command::FAILURE;
        }
        try {
            if ($connection === 'pgsql') {
                $process = new \Symfony\Component\Process\Process([$this->pgsqlBinary(), '--host=' . ($db['host'] ?? '127.0.0.1'), '--port=' . ($db['port'] ?? '5432'), '--username=' . ($db['username'] ?? 'postgres'), '--dbname=' . $database], null, ['PGPASSWORD' => $db['password'] ?? '']);
            } else {
                $process = new \Symfony\Component\Process\Process([$this->mysqlBinary(), '--host=' . ($db['host'] ?? '127.0.0.1'), '--port=' . ($db['port'] ?? '3306'), '--user=' . ($db['username'] ?? 'root'), '--password=' . ($db['password'] ?? ''), $database]);
            }
            $process->setTimeout(600);
            $stream = fopen($importPath, 'rb');
            if ($stream === false) {
                $this->error('Restore failed.');
                $this->error('The SQL backup file could not be opened for reading.');
                return \Illuminate\Console\Command::FAILURE;
            }
            $process->setInput($stream);
            $process->run();
            fclose($stream);
            if (!$process->isSuccessful()) {
                $this->error('Restore failed.');
                if ($process->getErrorOutput()) {
                    $this->error($process->getErrorOutput());
                }
                return \Illuminate\Console\Command::FAILURE;
            }
        } finally {
            if ($tempSqlPath && file_exists($tempSqlPath)) {
                @unlink($tempSqlPath);
            }
        }
        $this->info("Database restored successfully from {$filename}.");
        return \Illuminate\Console\Command::SUCCESS;
    }
}
