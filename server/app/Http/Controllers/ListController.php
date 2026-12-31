<?php

namespace App\Http\Controllers;

use App\Jobs\ProcessCsvImport;
use App\Models\ImportLog;
use App\Models\Lead;
use App\Models\LeadList;
use App\Services\MotivationScoreService;
use App\Services\ZipTimezoneService;
use Illuminate\Http\Request;
class ListController extends \App\Http\Controllers\Controller
{
    use \App\Http\Controllers\Concerns\ListController\Index;
    use \App\Http\Controllers\Concerns\ListController\Show;
    use \App\Http\Controllers\Concerns\ListController\Create;
    use \App\Http\Controllers\Concerns\ListController\Import;
    use \App\Http\Controllers\Concerns\ListController\ImportStatus;
    use \App\Http\Controllers\Concerns\ListController\Destroy;
    use \App\Http\Controllers\Concerns\ListController\ProcessImportSync;
    use \App\Http\Controllers\Concerns\ListController\AutoMapColumns;
    use \App\Http\Controllers\Concerns\ListController\MapRowToFields;
    use \App\Http\Controllers\Concerns\ListController\Preview;
    use \App\Http\Controllers\Concerns\ListController\SavedMappings;
    use \App\Http\Controllers\Concerns\ListController\SaveMappingAction;
    use \App\Http\Controllers\Concerns\ListController\DeleteMappingAction;
}
