<?php

namespace App\Models;

use App\Models\Scopes\TenantScope;
use App\Core\BaseModel as Model;
class DealOffer extends Model
{
    protected $table = 'deal_offers';
    public const STATUSES = \App\Support\Constants::DEAL_OFFER_STATUSES;
    public const FINANCING_TYPES = \App\Support\Constants::DEAL_OFFER_FINANCING_TYPES;
    protected $fillable = \App\Support\Constants::DATA_MAPS['APP_MODELS_DEALOFFER_FILLABLE'];
    protected function casts(): array
    {
        return \App\Support\Constants::DATA_MAPS['APP_MODELS_DEALOFFER_CASTS'];
    }
    protected static function booted(): void
    {
        static::addGlobalScope(new TenantScope());
    }
    public function deal()
    {
        return $this->belongsTo(Deal::class);
    }
    public function getIsExpiredAttribute(): bool
    {
        if (!$this->expiration_date) {
            return false;
        }
        return $this->expiration_date->isPast() && $this->status === \App\Support\Constants::ENUM_PENDING;
    }
}
