<?php

namespace App\Console\Commands\Concerns\BackupDatabase;

trait PgsqlDumpBinary
{
    private function pgsqlDumpBinary(): ?string
    {
        $configured = env('PGSQL_DUMP_BINARY');
        if (is_string($configured) && $configured !== '' && file_exists($configured)) {
            return $configured;
        }
        if (PHP_OS_FAMILY === 'Windows') {
            $candidates = ['C:\Program Files\PostgreSQL\17\bin\pg_dump.exe', 'C:\Program Files\PostgreSQL\16\bin\pg_dump.exe'];
            foreach ($candidates as $candidate) {
                if (file_exists($candidate)) {
                    return $candidate;
                }
            }
            return 'pg_dump.exe';
        }
        if (file_exists('/usr/bin/pg_dump')) {
            return '/usr/bin/pg_dump';
        }
        return 'pg_dump';
    }
}
