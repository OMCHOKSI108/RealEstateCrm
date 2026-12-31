<?php

namespace App\Models\Concerns\Goal;

trait User
{
    public function user()
    {
        return $this->belongsTo(\App\Models\User::class);
    }
}
