<?php

namespace App\Console\Commands\Concerns\RestoreDatabase;

trait MysqlBinary
{
    private function mysqlBinary(): string
    {
        $configured = env('MYSQL_CLIENT_BINARY');
        if (is_string($configured) && $configured !== '' && file_exists($configured)) {
            return $configured;
        }
        if (PHP_OS_FAMILY === 'Windows') {
            $candidates = [base_path('..\..\mysql\bin\mysql.exe'), base_path('..\mysql\bin\mysql.exe'), 'C:\xampp\mysql\bin\mysql.exe', 'C:\laragon\bin\mysql\mysql-8.0\bin\mysql.exe', 'C:\laragon\bin\mysql\mysql-8.4\bin\mysql.exe', 'C:\Program Files\MySQL\MySQL Server 8.0\bin\mysql.exe', 'C:\Program Files\MariaDB 10.4\bin\mysql.exe', 'C:\Program Files\MariaDB 10.5\bin\mysql.exe', 'C:\Program Files\MariaDB 10.6\bin\mysql.exe', 'C:\Program Files\MariaDB 10.11\bin\mysql.exe'];
            foreach ($candidates as $candidate) {
                if (file_exists($candidate)) {
                    return $candidate;
                }
            }
            return 'mysql.exe';
        }
        return 'mysql';
    }
}
