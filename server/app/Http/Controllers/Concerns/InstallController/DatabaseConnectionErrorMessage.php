<?php

namespace App\Http\Controllers\Concerns\InstallController;

trait DatabaseConnectionErrorMessage
{
    private function databaseConnectionErrorMessage(\Throwable $e): string
    {
        $message = strtolower($e->getMessage());
        return match (true) {
            str_contains($message, 'password authentication failed'), str_contains($message, 'access denied') => 'Database rejected the username/password. Verify the username and password assigned to your database.',
            str_contains($message, 'connection refused'), str_contains($message, 'could not connect'), str_contains($message, 'no such file or directory') => 'Could not reach the database server. Verify the host, port, and server status.',
            default => 'Could not connect to the database server. Verify the host, port, username, and password.',
        };
    }
}
