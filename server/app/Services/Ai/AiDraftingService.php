<?php

namespace App\Services\Ai;

use App\Models\Buyer;
use App\Models\Deal;
use App\Models\Lead;
use App\Models\Property;
class AiDraftingService extends \App\Services\Ai\BaseAiFeatureService
{
    use \App\Services\Ai\Concerns\AiDraftingService\ModeLabel;
    use \App\Services\Ai\Concerns\AiDraftingService\DraftFollowUp;
    use \App\Services\Ai\Concerns\AiDraftingService\DraftBuyerMessage;
    use \App\Services\Ai\Concerns\AiDraftingService\DraftSequenceStep;
    use \App\Services\Ai\Concerns\AiDraftingService\GeneratePropertyDescription;
    use \App\Services\Ai\Concerns\AiDraftingService\GenerateAllSequenceSteps;
    use \App\Services\Ai\Concerns\AiDraftingService\GenerateEmailSubjectLines;
    use \App\Services\Ai\Concerns\AiDraftingService\GenerateObjectionResponses;
    use \App\Services\Ai\Concerns\AiDraftingService\GenerateBuyerCriteria;
    use \App\Services\Ai\Concerns\AiDraftingService\GenerateCampaignPlan;
    use \App\Services\Ai\Concerns\AiDraftingService\GenerateMarketingKit;
}
