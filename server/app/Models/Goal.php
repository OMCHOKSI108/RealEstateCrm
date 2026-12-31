<?php

namespace App\Models;

use App\Models\Scopes\TenantScope;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Core\BaseModel as Model;
class Goal extends \App\Core\BaseModel
{
    use \App\Models\Concerns\Goal\Casts;
    use \App\Models\Concerns\Goal\Booted;
    use \App\Models\Concerns\Goal\User;
    use \App\Models\Concerns\Goal\Tenant;
    use \App\Models\Concerns\Goal\MetricLabel;
    use \App\Models\Concerns\Goal\MetricLabels;
    use \App\Models\Concerns\Goal\GetCurrentValue;
    use \App\Models\Concerns\Goal\GetProgressPercentage;
    use \App\Models\Concerns\Goal\GetPaceStatus;
    use \App\Models\Concerns\Goal\CountDealsClosedWon;
    use \App\Models\Concerns\Goal\SumRevenue;
    use \App\Models\Concerns\Goal\CountLeadsGenerated;
    use \App\Models\Concerns\Goal\CountActivities;
    use \App\Models\Concerns\Goal\CountCalls;
    use \App\Models\Concerns\Goal\CountOffersSent;
    use \Illuminate\Database\Eloquent\Factories\HasFactory;
    public const METRICS = \App\Support\Constants::GOAL_METRICS;
    public const METRIC_LABELS = \App\Support\Constants::GOAL_METRIC_LABELS;
    public const PERIODS = \App\Support\Constants::GOAL_PERIODS;
    protected $fillable = \App\Support\Constants::DATA_MAPS['APP_MODELS_GOAL_FILLABLE'];
}
