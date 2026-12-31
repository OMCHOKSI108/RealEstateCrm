<?php

namespace App\Http\Controllers;

use App\Models\Deal;
use App\Models\DealBuyerMatch;
use App\Models\Lead;
use App\Models\LeadSourceCost;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
class ReportController extends \App\Http\Controllers\Controller
{
    use \App\Http\Controllers\Concerns\ReportController\Index;
    use \App\Http\Controllers\Concerns\ReportController\DashboardData;
    use \App\Http\Controllers\Concerns\ReportController\ExportLeadsBySource;
    use \App\Http\Controllers\Concerns\ReportController\ExportTopAgents;
    use \App\Http\Controllers\Concerns\ReportController\ExportFunnel;
    use \App\Http\Controllers\Concerns\ReportController\ExportTeamPerformance;
    use \App\Http\Controllers\Concerns\ReportController\ExportListStacking;
}
