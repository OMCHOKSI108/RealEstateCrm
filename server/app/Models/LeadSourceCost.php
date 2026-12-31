<?php

namespace App\Models;

use App\Models\Scopes\TenantScope;
use App\Core\BaseModel as Model;

class LeadSourceCost extends Model
{
    protected $fillable = \App\Support\Constants::DATA_MAPS['APP_MODELS_LEADSOURCECOST_FILLABLE'];

    protected function casts(): array
    {
        return \App\Support\Constants::DATA_MAPS['APP_MODELS_LEADSOURCECOST_CASTS'];
    }

    protected static function booted(): void
    {
        static::addGlobalScope(new TenantScope);
    }
}
