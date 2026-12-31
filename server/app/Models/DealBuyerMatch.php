<?php

namespace App\Models;

use App\Core\BaseModel as Model;

class DealBuyerMatch extends Model
{
    protected $fillable = \App\Support\Constants::DATA_MAPS['APP_MODELS_DEALBUYERMATCH_FILLABLE'];

    protected function casts(): array
    {
        return \App\Support\Constants::DATA_MAPS['APP_MODELS_DEALBUYERMATCH_CASTS'];
    }

    public function deal()
    {
        return $this->belongsTo(Deal::class);
    }

    public function buyer()
    {
        return $this->belongsTo(Buyer::class);
    }
}
