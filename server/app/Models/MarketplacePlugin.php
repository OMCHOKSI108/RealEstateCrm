<?php

namespace App\Models;

use App\Core\BaseModel as Model;

class MarketplacePlugin extends Model
{
    protected $fillable = \App\Support\Constants::DATA_MAPS['APP_MODELS_MARKETPLACEPLUGIN_FILLABLE'];

    protected function casts(): array
    {
        return \App\Support\Constants::DATA_MAPS['APP_MODELS_MARKETPLACEPLUGIN_CASTS'];
    }
}
