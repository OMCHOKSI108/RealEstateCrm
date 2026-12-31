<?php

namespace App\Core;

use Illuminate\Database\Eloquent\Builder;

abstract class BaseRepository
{
    /** @return class-string<BaseModel> */
    abstract protected function modelClass(): string;

    public function query(): Builder
    {
        return $this->modelClass()::query();
    }
}
