<?php

namespace App\Services\Ai;

use App\Helpers\TenantFormatHelper;
use App\Models\Buyer;
use App\Models\Deal;
use App\Models\DealBuyerMatch;
use App\Models\Lead;
use App\Models\Property;
class AiInsightService extends \App\Services\Ai\BaseAiFeatureService
{
    use \App\Services\Ai\Concerns\AiInsightService\ModeLabel;
    use \App\Services\Ai\Concerns\AiInsightService\SummarizeNotes;
    use \App\Services\Ai\Concerns\AiInsightService\AnalyzeDeal;
    use \App\Services\Ai\Concerns\AiInsightService\AnalyzeDealWithActions;
    use \App\Services\Ai\Concerns\AiInsightService\ScoreLeadMotivation;
    use \App\Services\Ai\Concerns\AiInsightService\SuggestOfferStrategy;
    use \App\Services\Ai\Concerns\AiInsightService\QualifyLead;
    use \App\Services\Ai\Concerns\AiInsightService\AdviseDealStage;
    use \App\Services\Ai\Concerns\AiInsightService\AdviseDealStageWithActions;
    use \App\Services\Ai\Concerns\AiInsightService\SuggestCsvMapping;
    use \App\Services\Ai\Concerns\AiInsightService\ExplainBuyerMatch;
    use \App\Services\Ai\Concerns\AiInsightService\GenerateWeeklyDigest;
    use \App\Services\Ai\Concerns\AiInsightService\FlagDncRisks;
    use \App\Services\Ai\Concerns\AiInsightService\LeadSummary;
    use \App\Services\Ai\Concerns\AiInsightService\ComparableSalesAnalysis;
    use \App\Services\Ai\Concerns\AiInsightService\PipelineHealth;
    use \App\Services\Ai\Concerns\AiInsightService\RouteLead;
    use \App\Services\Ai\Concerns\AiInsightService\GenerateGoalForecast;
    use \App\Services\Ai\Concerns\AiInsightService\AnalyzeArv;
    use \App\Services\Ai\Concerns\AiInsightService\DraftDocumentContent;
    use \App\Services\Ai\Concerns\AiInsightService\AnalyzeCampaign;
    use \App\Services\Ai\Concerns\AiInsightService\AssessBuyerRisk;
    use \App\Services\Ai\Concerns\AiInsightService\RecommendGoals;
    use \App\Services\Ai\Concerns\AiInsightService\GeneratePortalDescription;
    use \App\Services\Ai\Concerns\AiInsightService\QualifyLeadForWorkflow;
    use \App\Services\Ai\Concerns\AiInsightService\SuggestTasks;
    use \App\Services\Ai\Concerns\AiInsightService\LeadBriefing;
    use \App\Services\Ai\Concerns\AiInsightService\DealBriefing;
    use \App\Services\Ai\Concerns\AiInsightService\BuyerBriefing;
    use \App\Services\Ai\Concerns\AiInsightService\ParseActionsFromResponse;
    use \App\Services\Ai\Concerns\AiInsightService\ParseStageAdviceResponse;
    use \App\Services\Ai\Concerns\AiInsightService\DetectStageFromText;
    use \App\Services\Ai\Concerns\AiInsightService\ValidateActions;
    use \App\Services\Ai\Concerns\AiInsightService\ExtractActionsFromText;
}
