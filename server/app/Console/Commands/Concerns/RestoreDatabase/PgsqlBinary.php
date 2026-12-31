<?php

namespace App\Console\Commands\Concerns\RestoreDatabase;

trait PgsqlBinary
{
    private function pgsqlBinary(): string
    {
        $configured = env('PGSQL_CLIENT_BINARY');
        if (is_string($configured) && $configured !== '' && file_exists($configured)) {
            return $configured;
        }
        if (PHP_OS_FAMILY === 'Windows') {
            $candidates = ['C:\Program Files\PostgreSQL\17\bin\psql.exe', 'C:\Program Files\PostgreSQL\16\bin\psql.exe'];
            foreach ($candidates as $candidate) {
                if (file_exists($candidate)) {
                    return $candidate;
                }
            }
            return 'psql.exe';
        }
        if (file_exists('/usr/bin/psql')) {
            return '/usr/bin/psql';
        }
        return 'psql';
    }
}
