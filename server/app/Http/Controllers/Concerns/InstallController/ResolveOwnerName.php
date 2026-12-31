<?php

namespace App\Http\Controllers\Concerns\InstallController;

trait ResolveOwnerName
{
    private function resolveOwnerName(false|int $owner): ?string
    {
        if ($owner === false) {
            return null;
        }
        if (function_exists('posix_getpwuid')) {
            $pw = @posix_getpwuid($owner);
            if (is_array($pw) && !empty($pw['name'])) {
                return $pw['name'];
            }
        }
        return (string) $owner;
    }
}
