<?php

namespace App\Jobs;

use App\Models\ImportLog;
use App\Models\Lead;
use App\Models\LeadList;
use App\Models\Tenant;
use App\Services\AiService;
use App\Services\MotivationScoreService;
use App\Services\ZipTimezoneService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
class ProcessCsvImport implements \Illuminate\Contracts\Queue\ShouldQueue
{
    use \App\Jobs\Concerns\ProcessCsvImport\Handle;
    use \App\Jobs\Concerns\ProcessCsvImport\AutoMapColumns;
    use \App\Jobs\Concerns\ProcessCsvImport\MapRowToFields;
    use \Illuminate\Foundation\Bus\Dispatchable, \Illuminate\Queue\InteractsWithQueue, \Illuminate\Bus\Queueable, \Illuminate\Queue\SerializesModels;
    public int $tries = 1;
    public int $timeout = 600;
    public function __construct(protected int $importLogId, protected string $filePath, protected int $tenantId, protected int $listId, protected ?array $columnMapping = null, protected string $dedupeStrategy = \App\Support\Constants::ENUM_SKIP)
    {
    }
}
