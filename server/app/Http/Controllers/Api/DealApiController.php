<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Deal;
use App\Models\Activity;
use App\Models\AuditLog;
use App\Events\DealStageChanged;
use App\Facades\Hooks;
use App\Services\BusinessModeService;
use App\Services\BuyerMatchService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
class DealApiController extends Controller
{
    public function index(Request $request)
    {
        $tenant = $request->attributes->get('tenant');
        $query = Deal::withoutGlobalScopes()->where('tenant_id', $tenant->id)->with([\App\Support\Constants::ENUM_LEAD, \App\Support\Constants::ENUM_AGENT]);
        if ($request->filled('stage')) {
            $query->where('stage', $request->stage);
        }
        if ($request->filled('agent_id')) {
            $query->where('agent_id', $request->agent_id);
        }
        if ($request->filled('since')) {
            $query->where('created_at', '>=', $request->since);
        }
        return response()->json($query->latest()->paginate($request->integer('per_page', 25)));
    }
    public function show(Request $request, int $id)
    {
        $tenant = $request->attributes->get('tenant');
        $deal = Deal::withoutGlobalScopes()->where('tenant_id', $tenant->id)->with(['lead.property', \App\Support\Constants::ENUM_AGENT, 'documents', 'buyerMatches.buyer'])->findOrFail($id);
        return response()->json($deal);
    }
    public function store(Request $request)
    {
        $tenant = $request->attributes->get('tenant');
        $isRE = BusinessModeService::isRealEstate($tenant);
        $rules = ['lead_id' => \App\Support\Constants::VALIDATION_RULES['REQUIRED_INTEGER_9f6679f3'], 'agent_id' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_INTEGER_7cdf1990'], 'title' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_STRING_MAX_255_ce922edf'], 'stage' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_IN__2c10d592'] . implode(',', array_keys(Deal::stages())), 'contract_price' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_NUMERIC_MIN_0_cd2f5084'], 'earnest_money' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_NUMERIC_MIN_0_cd2f5084'], 'contract_date' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_DATE_089bf9a6'], 'closing_date' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_DATE_089bf9a6'], \App\Support\Constants::ENUM_NOTES => \App\Support\Constants::VALIDATION_RULES['NULLABLE_STRING_c3ac9b46']];
        if ($isRE) {
            $rules += ['listing_commission_pct' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_NUMERIC_MIN_0_MAX_100_2bc6bb34'], 'buyer_commission_pct' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_NUMERIC_MIN_0_MAX_100_2bc6bb34'], 'total_commission' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_NUMERIC_MIN_0_cd2f5084'], 'brokerage_split_pct' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_NUMERIC_MIN_0_MAX_100_2bc6bb34'], 'mls_number' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_STRING_MAX_50_64d39b69'], 'listing_date' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_DATE_089bf9a6'], 'days_on_market' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_INTEGER_MIN_0_415b0c2b']];
        } else {
            $rules += ['assignment_fee' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_NUMERIC_MIN_0_cd2f5084'], 'inspection_period_days' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_INTEGER_MIN_0_415b0c2b']];
        }
        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            return response()->json(['error' => 'Validation failed.', 'details' => $validator->errors()], 422);
        }
        $data = $validator->validated();
        $data['tenant_id'] = $tenant->id;
        $data['stage'] = $data['stage'] ?? \App\Services\BusinessModeService::getDefaultStage();
        $data['stage_changed_at'] = now();
        // Verify lead belongs to tenant
        $lead = \App\Models\Lead::withoutGlobalScopes()->where('tenant_id', $tenant->id)->findOrFail($data['lead_id']);
        if (empty($data['title'])) {
            $data['title'] = $lead->full_name . ' Deal';
        }
        $deal = Deal::withoutGlobalScopes()->create($data);
        AuditLog::log('deal.created_via_api', $deal);
        return response()->json(['success' => true, 'deal_id' => $deal->id], 201);
    }
    public function update(Request $request, int $id)
    {
        $tenant = $request->attributes->get('tenant');
        $deal = Deal::withoutGlobalScopes()->where('tenant_id', $tenant->id)->findOrFail($id);
        $isRE = BusinessModeService::isRealEstate($tenant);
        $rules = ['stage' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_IN__2c10d592'] . implode(',', array_keys(Deal::stages())), 'contract_price' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_NUMERIC_MIN_0_cd2f5084'], 'earnest_money' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_NUMERIC_MIN_0_cd2f5084'], 'contract_date' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_DATE_089bf9a6'], 'closing_date' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_DATE_089bf9a6'], \App\Support\Constants::ENUM_NOTES => \App\Support\Constants::VALIDATION_RULES['NULLABLE_STRING_c3ac9b46']];
        if ($isRE) {
            $rules += ['listing_commission_pct' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_NUMERIC_MIN_0_MAX_100_2bc6bb34'], 'buyer_commission_pct' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_NUMERIC_MIN_0_MAX_100_2bc6bb34'], 'total_commission' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_NUMERIC_MIN_0_cd2f5084'], 'brokerage_split_pct' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_NUMERIC_MIN_0_MAX_100_2bc6bb34'], 'mls_number' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_STRING_MAX_50_64d39b69'], 'listing_date' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_DATE_089bf9a6'], 'days_on_market' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_INTEGER_MIN_0_415b0c2b']];
        } else {
            $rules += ['assignment_fee' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_NUMERIC_MIN_0_cd2f5084'], 'inspection_period_days' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_INTEGER_MIN_0_415b0c2b']];
        }
        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            return response()->json(['error' => 'Validation failed.', 'details' => $validator->errors()], 422);
        }
        $data = $validator->validated();
        // Handle stage change
        if (isset($data['stage']) && $data['stage'] !== $deal->stage) {
            $oldStage = $deal->stage;
            $data['stage_changed_at'] = now();
            $deal->update($data);
            Activity::withoutGlobalScopes()->create(['tenant_id' => $tenant->id, 'lead_id' => $deal->lead_id, 'agent_id' => $deal->agent_id, \App\Support\Constants::ENUM_TYPE => \App\Support\Constants::ENUM_STAGE_CHANGE, 'subject' => 'Deal stage changed via API', 'body' => 'Stage changed from "' . Deal::stageLabel($oldStage) . '" to "' . Deal::stageLabel($data['stage']) . '"', 'logged_at' => now()]);
            event(new DealStageChanged($deal, $oldStage));
            Hooks::doAction('deal.stage_changed', $deal, $oldStage);
            if ($data['stage'] === \App\Services\BusinessModeService::getBuyerMatchTriggerStage()) {
                app(BuyerMatchService::class)->matchForDeal($deal);
            }
        } else {
            $deal->update($data);
        }
        return response()->json(['success' => true, \App\Support\Constants::ENUM_DEAL => $deal->fresh()]);
    }
    /**
     * GET /api/v1/deals/stages
     */
    public function stages()
    {
        return response()->json(Deal::stages());
    }
}
