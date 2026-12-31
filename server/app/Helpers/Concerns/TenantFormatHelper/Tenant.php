<?php

namespace App\Helpers\Concerns\TenantFormatHelper;

trait Tenant
{
    protected static function tenant(): ?\App\Models\Tenant
    {
        if (static::$cachedTenant) {
            return static::$cachedTenant;
        }
        if (auth()->check() && auth()->user()->tenant) {
            static::$cachedTenant = auth()->user()->tenant;
            return static::$cachedTenant;
        }
        return null;
    }
}
