<?php

namespace App\Http\Controllers;

use App\Models\AiLog;
use App\Models\Buyer;
use App\Models\Campaign;
use App\Models\ComparableSale;
use App\Models\Deal;
use App\Models\DealBuyerMatch;
use App\Models\Goal;
use App\Models\Lead;
use App\Models\Property;
use App\Services\AiService;
use Illuminate\Http\Request;
class AiController extends \App\Http\Controllers\Controller
{
    use \App\Http\Controllers\Concerns\AiController\Ai;
    use \App\Http\Controllers\Concerns\AiController\DraftFollowUp;
    use \App\Http\Controllers\Concerns\AiController\SummarizeNotes;
    use \App\Http\Controllers\Concerns\AiController\AnalyzeDeal;
    use \App\Http\Controllers\Concerns\AiController\DraftBuyerMessage;
    use \App\Http\Controllers\Concerns\AiController\ScoreLead;
    use \App\Http\Controllers\Concerns\AiController\DraftSequenceStep;
    use \App\Http\Controllers\Concerns\AiController\TestConnection;
    use \App\Http\Controllers\Concerns\AiController\ListModels;
    use \App\Http\Controllers\Concerns\AiController\OfferStrategy;
    use \App\Http\Controllers\Concerns\AiController\PropertyDescription;
    use \App\Http\Controllers\Concerns\AiController\DealStageAdvice;
    use \App\Http\Controllers\Concerns\AiController\SuggestCsvMapping;
    use \App\Http\Controllers\Concerns\AiController\GenerateAllSequenceSteps;
    use \App\Http\Controllers\Concerns\AiController\ExplainBuyerMatch;
    use \App\Http\Controllers\Concerns\AiController\WeeklyDigest;
    use \App\Http\Controllers\Concerns\AiController\DncRiskCheck;
    use \App\Http\Controllers\Concerns\AiController\ApplyScore;
    use \App\Http\Controllers\Concerns\AiController\SuggestTasks;
    use \App\Http\Controllers\Concerns\AiController\ObjectionResponses;
    use \App\Http\Controllers\Concerns\AiController\LeadSummary;
    use \App\Http\Controllers\Concerns\AiController\ComparableSales;
    use \App\Http\Controllers\Concerns\AiController\EmailSubjectLines;
    use \App\Http\Controllers\Concerns\AiController\DraftEmail;
    use \App\Http\Controllers\Concerns\AiController\PipelineHealth;
    use \App\Http\Controllers\Concerns\AiController\ArvAnalysis;
    use \App\Http\Controllers\Concerns\AiController\DraftDocument;
    use \App\Http\Controllers\Concerns\AiController\CampaignInsights;
    use \App\Http\Controllers\Concerns\AiController\BuyerRiskAssessment;
    use \App\Http\Controllers\Concerns\AiController\GoalRecommendations;
    use \App\Http\Controllers\Concerns\AiController\PortalDescription;
    use \App\Http\Controllers\Concerns\AiController\ApplyPropertyField;
    use \App\Http\Controllers\Concerns\AiController\ApplyLeadDnc;
    use \App\Http\Controllers\Concerns\AiController\ApplyBuyerNotes;
    use \App\Http\Controllers\Concerns\AiController\ApplyCampaignNotes;
    use \App\Http\Controllers\Concerns\AiController\GenerateBuyerNotes;
    use \App\Http\Controllers\Concerns\AiController\GenerateCampaignNotes;
    use \App\Http\Controllers\Concerns\AiController\LeadBriefing;
    use \App\Http\Controllers\Concerns\AiController\DealBriefing;
    use \App\Http\Controllers\Concerns\AiController\BuyerBriefing;
    use \App\Http\Controllers\Concerns\AiController\MarketingKit;
    use \App\Http\Controllers\Concerns\AiController\RunAiRequest;
}
