<?php

namespace App\Models;

use App\Models\Scopes\TenantScope;
use App\Core\BaseModel as Model;

class Tag extends Model
{
    protected $fillable = \App\Support\Constants::DATA_MAPS['APP_MODELS_TAG_FILLABLE'];

    protected static function booted(): void
    {
        static::addGlobalScope(new TenantScope);
    }

    public function leads()
    {
        return $this->morphedByMany(Lead::class, 'taggable');
    }

    public function deals()
    {
        return $this->morphedByMany(Deal::class, 'taggable');
    }
}
