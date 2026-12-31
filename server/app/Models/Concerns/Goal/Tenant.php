<?php

namespace App\Models\Concerns\Goal;

trait Tenant
{
    public function tenant()
    {
        return $this->belongsTo(\App\Models\Tenant::class);
    }
}
