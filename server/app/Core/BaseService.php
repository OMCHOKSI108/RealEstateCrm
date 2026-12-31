<?php

namespace App\Core;

abstract class BaseService
{
    protected function transaction(callable $operation): mixed
    {
        return \Illuminate\Support\Facades\DB::transaction($operation);
    }
}
