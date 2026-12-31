<?php

namespace App\Models\Concerns\Goal;

trait Casts
{
    protected function casts(): array
    {
        return \App\Support\Constants::DATA_MAPS['APP_MODELS_CONCERNS_GOAL_CASTS_CASTS'];
    }
}
