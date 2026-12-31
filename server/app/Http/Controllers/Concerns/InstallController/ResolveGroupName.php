<?php

namespace App\Http\Controllers\Concerns\InstallController;

trait ResolveGroupName
{
    private function resolveGroupName(false|int $group): ?string
    {
        if ($group === false) {
            return null;
        }
        if (function_exists('posix_getgrgid')) {
            $gr = @posix_getgrgid($group);
            if (is_array($gr) && !empty($gr['name'])) {
                return $gr['name'];
            }
        }
        return (string) $group;
    }
}
