<?php

namespace App\Http\Controllers\Concerns\InstallController;

trait DetectEnvironment
{
    /**
     * Detect the server environment for tailored install hints.
     */
    private function detectEnvironment(): string
    {
        if (stripos(PHP_OS, 'WIN') === 0) {
            $serverPath = $_SERVER['SERVER_SOFTWARE'] ?? '';
            if (stripos($serverPath, 'xampp') !== false || is_dir('C:\xampp')) {
                return 'xampp';
            }
            if (stripos($serverPath, 'wamp') !== false || is_dir('C:\wamp64')) {
                return 'wamp';
            }
            return 'windows';
        }
        if (is_dir('/opt/lampp')) {
            return 'xampp-linux';
        }
        if (file_exists('/etc/debian_version') || file_exists('/etc/lsb-release')) {
            return 'debian';
        }
        if (file_exists('/etc/redhat-release') || file_exists('/etc/centos-release')) {
            return 'rhel';
        }
        if (file_exists('/.dockerenv')) {
            return 'docker';
        }
        return 'linux';
    }
}
