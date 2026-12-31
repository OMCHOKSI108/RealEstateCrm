<?php

namespace App\Models\Concerns\Goal;

trait Booted
{
    protected static function booted(): void
    {
        static::addGlobalScope(new \App\Models\Scopes\TenantScope());
    }
}
