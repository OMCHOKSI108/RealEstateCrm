<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Lead;
use App\Models\Property;
use App\Services\AddressNormalizationService;
use App\Services\AiService;
use App\Services\CustomFieldService;
use App\Services\LeadDistributionService;
use App\Services\MotivationScoreService;
use App\Services\ZipTimezoneService;
use Illuminate\Http\Request;
use App\Notifications\LeadAssigned;
use Illuminate\Support\Facades\Validator;
class LeadIngestController extends \App\Http\Controllers\Controller
{
    use \App\Http\Controllers\Api\Concerns\LeadIngestController\Store;
    use \App\Http\Controllers\Api\Concerns\LeadIngestController\Index;
    use \App\Http\Controllers\Api\Concerns\LeadIngestController\Show;
    use \App\Http\Controllers\Api\Concerns\LeadIngestController\Update;
    use \App\Http\Controllers\Api\Concerns\LeadIngestController\ResolveLeadSource;
    use \App\Http\Controllers\Api\Concerns\LeadIngestController\BuildNotes;
    use \App\Http\Controllers\Api\Concerns\LeadIngestController\FindDuplicate;
    use \App\Http\Controllers\Api\Concerns\LeadIngestController\ResolvePropertyType;
}
