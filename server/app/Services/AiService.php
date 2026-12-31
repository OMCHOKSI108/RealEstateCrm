<?php

namespace App\Services;

use App\Models\Buyer;
use App\Models\Deal;
use App\Models\DealBuyerMatch;
use App\Models\Lead;
use App\Models\Property;
use App\Models\Tenant;
use App\Services\Ai\AiDraftingService;
use App\Services\Ai\AiInsightService;
use App\Services\AiProviders\AiProviderInterface;
use App\Services\AiProviders\AnthropicProvider;
use App\Services\AiProviders\CustomOpenAiProvider;
use App\Services\AiProviders\GeminiProvider;
use App\Services\AiProviders\OllamaProvider;
use App\Services\AiProviders\OpenAiProvider;
class AiService extends \App\Core\BaseService
{
    use \App\Services\Concerns\AiService\IsAvailable;
    use \App\Services\Concerns\AiService\TestConnection;
    use \App\Services\Concerns\AiService\ListModels;
    use \App\Services\Concerns\AiService\CreateProvider;
    use \App\Services\Concerns\AiService\DraftFollowUp;
    use \App\Services\Concerns\AiService\SummarizeNotes;
    use \App\Services\Concerns\AiService\AnalyzeDeal;
    use \App\Services\Concerns\AiService\AnalyzeDealWithActions;
    use \App\Services\Concerns\AiService\DraftBuyerMessage;
    use \App\Services\Concerns\AiService\ScoreLeadMotivation;
    use \App\Services\Concerns\AiService\DraftSequenceStep;
    use \App\Services\Concerns\AiService\SuggestOfferStrategy;
    use \App\Services\Concerns\AiService\QualifyLead;
    use \App\Services\Concerns\AiService\GeneratePropertyDescription;
    use \App\Services\Concerns\AiService\AdviseDealStage;
    use \App\Services\Concerns\AiService\AdviseDealStageWithActions;
    use \App\Services\Concerns\AiService\SuggestCsvMapping;
    use \App\Services\Concerns\AiService\GenerateAllSequenceSteps;
    use \App\Services\Concerns\AiService\ExplainBuyerMatch;
    use \App\Services\Concerns\AiService\GenerateWeeklyDigest;
    use \App\Services\Concerns\AiService\FlagDncRisks;
    use \App\Services\Concerns\AiService\GenerateObjectionResponses;
    use \App\Services\Concerns\AiService\SuggestTasks;
    use \App\Services\Concerns\AiService\LeadSummary;
    use \App\Services\Concerns\AiService\ComparableSalesAnalysis;
    use \App\Services\Concerns\AiService\GenerateEmailSubjectLines;
    use \App\Services\Concerns\AiService\RouteLead;
    use \App\Services\Concerns\AiService\PipelineHealth;
    use \App\Services\Concerns\AiService\GenerateGoalForecast;
    use \App\Services\Concerns\AiService\AnalyzeArv;
    use \App\Services\Concerns\AiService\DraftDocumentContent;
    use \App\Services\Concerns\AiService\AnalyzeCampaign;
    use \App\Services\Concerns\AiService\AssessBuyerRisk;
    use \App\Services\Concerns\AiService\RecommendGoals;
    use \App\Services\Concerns\AiService\GeneratePortalDescription;
    use \App\Services\Concerns\AiService\QualifyLeadForWorkflow;
    use \App\Services\Concerns\AiService\GenerateBuyerCriteria;
    use \App\Services\Concerns\AiService\GenerateCampaignPlan;
    use \App\Services\Concerns\AiService\LeadBriefing;
    use \App\Services\Concerns\AiService\DealBriefing;
    use \App\Services\Concerns\AiService\BuyerBriefing;
    use \App\Services\Concerns\AiService\ResolveProvider;
    use \App\Services\Concerns\AiService\Drafting;
    use \App\Services\Concerns\AiService\Insights;
    protected ?\App\Services\AiProviders\AiProviderInterface $provider = null;
    protected \App\Models\Tenant $tenant;
    protected ?\App\Services\Ai\AiDraftingService $draftingService = null;
    protected ?\App\Services\Ai\AiInsightService $insightService = null;
    public function __construct(\App\Models\Tenant $tenant)
    {
        $this->tenant = $tenant;
        if ($tenant->ai_enabled && $tenant->ai_provider) {
            $this->provider = $this->resolveProvider($tenant);
        }
    }
}
