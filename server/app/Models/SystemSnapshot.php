<?php

namespace App\Models;

use App\Models\Scopes\TenantScope;
use App\Core\BaseModel as Model;
class SystemSnapshot extends Model
{
    protected $fillable = \App\Support\Constants::DATA_MAPS['APP_MODELS_SYSTEMSNAPSHOT_FILLABLE'];
    protected static function booted(): void
    {
        static::addGlobalScope(new TenantScope());
    }
    protected function casts(): array
    {
        return \App\Support\Constants::DATA_MAPS['APP_MODELS_SYSTEMSNAPSHOT_CASTS'];
    }
}
