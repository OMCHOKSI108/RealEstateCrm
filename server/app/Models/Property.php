<?php

namespace App\Models;

use App\Models\Scopes\TenantScope;
use App\Services\AddressNormalizationService;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Core\BaseModel as Model;

class Property extends Model
{
    use HasFactory;

    protected $fillable = \App\Support\Constants::DATA_MAPS['APP_MODELS_PROPERTY_FILLABLE'];

    protected function casts(): array
    {
        return \App\Support\Constants::DATA_MAPS['APP_MODELS_PROPERTY_CASTS'];
    }

    protected static function booted(): void
    {
        static::addGlobalScope(new TenantScope);

        static::saving(function (Property $property) {
            if ($property->isDirty('address') && $property->address) {
                $property->address = AddressNormalizationService::normalize($property->address);
            }
            if ($property->isDirty('city') && $property->city) {
                $property->city = AddressNormalizationService::normalizeCity($property->city);
            }
            if ($property->isDirty('state') && $property->state) {
                $property->state = AddressNormalizationService::normalizeState($property->state);
            }
            if ($property->isDirty('zip_code') && $property->zip_code) {
                $property->zip_code = AddressNormalizationService::normalizeZipCode($property->zip_code);
            }
        });
    }

    public function lead()
    {
        return $this->belongsTo(Lead::class);
    }

    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }

    public function comparableSales()
    {
        return $this->hasMany(ComparableSale::class)->latest('sale_date');
    }

    public function showings()
    {
        return $this->hasMany(Showing::class);
    }

    public function openHouses()
    {
        return $this->hasMany(OpenHouse::class);
    }

    public function getFullAddressAttribute(): string
    {
        return "{$this->address}, {$this->city}, {$this->state} {$this->zip_code}";
    }

    public function getAssignmentFeeAttribute(): ?float
    {
        if ($this->our_offer && $this->after_repair_value && $this->repair_estimate) {
            return $this->our_offer - ($this->after_repair_value * 0.70) - $this->repair_estimate;
        }
        return null;
    }

    public function getMaoAttribute(): ?float
    {
        if ($this->after_repair_value && $this->repair_estimate) {
            return ($this->after_repair_value * 0.70) - $this->repair_estimate;
        }
        return null;
    }
}
