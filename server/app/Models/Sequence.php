<?php

namespace App\Models;

use App\Models\Scopes\TenantScope;
use App\Core\BaseModel as Model;

class Sequence extends Model
{
    protected $fillable = \App\Support\Constants::DATA_MAPS['APP_MODELS_SEQUENCE_FILLABLE'];

    protected function casts(): array
    {
        return \App\Support\Constants::DATA_MAPS['APP_MODELS_SEQUENCE_CASTS'];
    }

    protected static function booted(): void
    {
        static::addGlobalScope(new TenantScope);
    }

    public function steps()
    {
        return $this->hasMany(SequenceStep::class)->orderBy('order');
    }

    public function enrollments()
    {
        return $this->hasMany(SequenceEnrollment::class);
    }
}
