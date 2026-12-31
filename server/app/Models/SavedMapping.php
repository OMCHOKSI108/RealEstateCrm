<?php

namespace App\Models;

use App\Models\Scopes\TenantScope;
use App\Core\BaseModel as Model;

class SavedMapping extends Model
{
    protected $fillable = \App\Support\Constants::DATA_MAPS['APP_MODELS_SAVEDMAPPING_FILLABLE'];

    protected function casts(): array
    {
        return \App\Support\Constants::DATA_MAPS['APP_MODELS_SAVEDMAPPING_CASTS'];
    }

    protected static function booted(): void
    {
        static::addGlobalScope(new TenantScope);
    }
}
