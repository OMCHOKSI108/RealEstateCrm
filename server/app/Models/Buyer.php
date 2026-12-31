<?php

namespace App\Models;

use App\Models\Scopes\TenantScope;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Core\BaseModel as Model;
class Buyer extends Model
{
    use HasFactory;
    protected $fillable = \App\Support\Constants::DATA_MAPS['APP_MODELS_BUYER_FILLABLE'];
    protected function casts(): array
    {
        return \App\Support\Constants::DATA_MAPS['APP_MODELS_BUYER_CASTS'];
    }
    protected static function booted(): void
    {
        static::addGlobalScope(new TenantScope());
    }
    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }
    public function dealMatches()
    {
        return $this->hasMany(DealBuyerMatch::class);
    }
    public function transactions()
    {
        return $this->hasMany(BuyerTransaction::class)->latest('close_date');
    }
    public function getFullNameAttribute(): string
    {
        return "{$this->first_name} {$this->last_name}";
    }
}
