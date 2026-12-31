<?php

namespace App\Services;

use App\Models\Lead;
use App\Models\Property;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
class ClientClusterService extends \App\Core\BaseService
{
    use \App\Services\Concerns\ClientClusterService\GetClusters;
    /**
     * Zoom level to degree grid step mapping.
     */
    protected array $gridSteps = \App\Support\Constants::DATA_MAPS['APP_SERVICES_CLIENTCLUSTERSERVICE_GRIDSTEPS'];
}
