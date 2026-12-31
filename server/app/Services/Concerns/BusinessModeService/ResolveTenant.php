<?php

namespace App\Services\Concerns\BusinessModeService;

trait ResolveTenant
{
    /**
     * Resolve the tenant from the given argument or the auth context.
     */
    protected static function resolveTenant(?\App\Models\Tenant $tenant = null): ?\App\Models\Tenant
    {
        if ($tenant) {
            return $tenant;
        }
        return auth()->check() ? auth()->user()->tenant : null;
    }
}
