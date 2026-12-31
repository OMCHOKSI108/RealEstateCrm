<?php

namespace App\Helpers\Concerns\TenantFormatHelper;

trait SetTenant
{
    /**
     * Set tenant explicitly (for jobs/commands without auth).
     */
    public static function setTenant(\App\Models\Tenant $tenant): void
    {
        static::$cachedTenant = $tenant;
    }
}
