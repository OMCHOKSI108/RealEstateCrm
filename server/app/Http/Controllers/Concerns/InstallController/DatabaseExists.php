<?php

namespace App\Http\Controllers\Concerns\InstallController;

trait DatabaseExists
{
    private function databaseExists(\PDO $pdo, string $dbName): bool
    {
        try {
            $driver = $pdo->getAttribute(\PDO::ATTR_DRIVER_NAME);
            if ($driver === 'pgsql') {
                $statement = $pdo->prepare('SELECT 1 FROM pg_database WHERE datname = ?');
                $statement->execute([$dbName]);
                return (bool) $statement->fetchColumn();
            }
            $statement = $pdo->prepare('SELECT SCHEMA_NAME FROM INFORMATION_SCHEMA.SCHEMATA WHERE SCHEMA_NAME = ?');
            $statement->execute([$dbName]);
            return (bool) $statement->fetchColumn();
        } catch (\Throwable) {
            return false;
        }
    }
}
