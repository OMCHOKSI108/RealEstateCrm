<?php

namespace App\Models;

use App\Models\Scopes\TenantScope;
use App\Core\BaseModel as Model;

class SequenceEnrollment extends Model
{
    protected $fillable = \App\Support\Constants::DATA_MAPS['APP_MODELS_SEQUENCEENROLLMENT_FILLABLE'];

    protected function casts(): array
    {
        return \App\Support\Constants::DATA_MAPS['APP_MODELS_SEQUENCEENROLLMENT_CASTS'];
    }

    protected static function booted(): void
    {
        static::addGlobalScope(new TenantScope);
    }

    public function sequence()
    {
        return $this->belongsTo(Sequence::class);
    }

    public function lead()
    {
        return $this->belongsTo(Lead::class);
    }
}
