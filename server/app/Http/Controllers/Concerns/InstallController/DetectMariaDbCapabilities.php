<?php

namespace App\Http\Controllers\Concerns\InstallController;

trait DetectMariaDbCapabilities
{
    private function detectMariaDbCapabilities(\PDO $pdo): array
    {
        $grants = [];
        try {
            $grants = $pdo->query('SHOW GRANTS FOR CURRENT_USER()')->fetchAll(\PDO::FETCH_COLUMN);
        } catch (\Throwable) {
            return ['can_create_users' => false, 'can_grant_privileges' => false];
        }
        $grantText = strtoupper(implode(' ', $grants));
        $hasGlobalAll = str_contains($grantText, 'ALL PRIVILEGES ON *.*');
        return ['can_create_users' => $hasGlobalAll || str_contains($grantText, 'CREATE USER'), 'can_grant_privileges' => $hasGlobalAll || str_contains($grantText, 'GRANT OPTION')];
    }
}
