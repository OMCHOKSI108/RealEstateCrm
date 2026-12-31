<?php

namespace App\Http\Controllers\Concerns\InstallController;

trait DetectWebServerIdentity
{
    private function detectWebServerIdentity(): array
    {
        $user = null;
        $group = null;
        if (function_exists('posix_geteuid') && function_exists('posix_getpwuid')) {
            $pw = @posix_getpwuid(posix_geteuid());
            $user = is_array($pw) ? $pw['name'] ?? null : null;
        }
        if (function_exists('posix_getegid') && function_exists('posix_getgrgid')) {
            $gr = @posix_getgrgid(posix_getegid());
            $group = is_array($gr) ? $gr['name'] ?? null : null;
        }
        return [\App\Support\Constants::ENUM_USER => $user, 'group' => $group];
    }
}
