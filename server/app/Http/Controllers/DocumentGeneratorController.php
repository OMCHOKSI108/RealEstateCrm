<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Deal;
use App\Models\DocumentTemplate;
use App\Models\GeneratedDocument;
use App\Services\DocumentMergeService;
use Illuminate\Http\Request;
class DocumentGeneratorController extends \App\Http\Controllers\Controller
{
    use \App\Http\Controllers\Concerns\DocumentGeneratorController\Create;
    use \App\Http\Controllers\Concerns\DocumentGeneratorController\PreviewWithDeal;
    use \App\Http\Controllers\Concerns\DocumentGeneratorController\Store;
    use \App\Http\Controllers\Concerns\DocumentGeneratorController\Show;
    use \App\Http\Controllers\Concerns\DocumentGeneratorController\PrintDocument;
    use \App\Http\Controllers\Concerns\DocumentGeneratorController\Destroy;
    use \App\Http\Controllers\Concerns\DocumentGeneratorController\InvestorPacket;
    protected \App\Services\DocumentMergeService $mergeService;
    public function __construct(\App\Services\DocumentMergeService $mergeService)
    {
        $this->mergeService = $mergeService;
    }
}
