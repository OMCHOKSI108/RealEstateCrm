<?php

namespace App\Models;

use App\Models\Scopes\TenantScope;
use App\Core\BaseModel as Model;

class Webhook extends Model
{
    protected $fillable = \App\Support\Constants::DATA_MAPS['APP_MODELS_WEBHOOK_FILLABLE'];

    protected function casts(): array
    {
        return \App\Support\Constants::DATA_MAPS['APP_MODELS_WEBHOOK_CASTS'];
    }

    protected static function booted(): void
    {
        static::addGlobalScope(new TenantScope);
    }

    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }
}
