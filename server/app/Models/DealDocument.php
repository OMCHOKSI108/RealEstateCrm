<?php

namespace App\Models;

use App\Models\Scopes\TenantScope;
use App\Core\BaseModel as Model;

class DealDocument extends Model
{
    protected $fillable = \App\Support\Constants::DATA_MAPS['APP_MODELS_DEALDOCUMENT_FILLABLE'];

    protected static function booted(): void
    {
        static::addGlobalScope(new TenantScope);
    }

    /**
     * Get the deal this document belongs to.
     */
    public function deal()
    {
        return $this->belongsTo(Deal::class);
    }
}
