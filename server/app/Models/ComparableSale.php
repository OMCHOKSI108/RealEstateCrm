<?php

namespace App\Models;

use App\Models\Scopes\TenantScope;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Core\BaseModel as Model;

class ComparableSale extends Model
{
    use HasFactory;

    protected $fillable = \App\Support\Constants::DATA_MAPS['APP_MODELS_COMPARABLESALE_FILLABLE'];

    protected function casts(): array
    {
        return \App\Support\Constants::DATA_MAPS['APP_MODELS_COMPARABLESALE_CASTS'];
    }

    protected static function booted(): void
    {
        static::addGlobalScope(new TenantScope);
    }

    public function property()
    {
        return $this->belongsTo(Property::class);
    }

    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }

    /**
     * Calculate adjusted price from sale_price + sum of adjustments.
     */
    public function calculateAdjustedPrice(): float
    {
        $adjustments = $this->adjustments ?? [];
        $adjustmentTotal = array_sum(array_values($adjustments));

        return (float) $this->sale_price + $adjustmentTotal;
    }
}
