<?php

namespace App\Helpers\Concerns\TenantFormatHelper;

trait ForgetTenant
{
    /**
     * Drop the cached tenant so the next call resolves again from auth.
     * Needed when one process handles several tenants in turn.
     */
    public static function forgetTenant(): void
    {
        static::$cachedTenant = null;
    }
}
