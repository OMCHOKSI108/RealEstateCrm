<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Buyer;
use App\Services\BusinessModeService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
class BuyerApiController extends Controller
{
    public function index(Request $request)
    {
        $tenant = $request->attributes->get('tenant');
        $query = Buyer::withoutGlobalScopes()->where('tenant_id', $tenant->id);
        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('first_name', 'like', "%{$s}%")->orWhere('last_name', 'like', "%{$s}%")->orWhere('company', 'like', "%{$s}%")->orWhere(\App\Support\Constants::ENUM_EMAIL, 'like', "%{$s}%");
            });
        }
        if ($request->filled('state')) {
            $query->whereJsonContains('preferred_states', strtoupper($request->state));
        }
        return response()->json($query->latest()->paginate($request->integer('per_page', 25)));
    }
    public function show(Request $request, int $id)
    {
        $tenant = $request->attributes->get('tenant');
        $buyer = Buyer::withoutGlobalScopes()->where('tenant_id', $tenant->id)->with('dealMatches')->findOrFail($id);
        return response()->json($buyer);
    }
    public function store(Request $request)
    {
        $tenant = $request->attributes->get('tenant');
        $terms = BusinessModeService::getTerminology($tenant);
        $isRE = BusinessModeService::isRealEstate($tenant);
        $rules = ['first_name' => \App\Support\Constants::VALIDATION_RULES['REQUIRED_STRING_MAX_255_ba32e1bf'], 'last_name' => \App\Support\Constants::VALIDATION_RULES['REQUIRED_STRING_MAX_255_ba32e1bf'], 'company' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_STRING_MAX_255_ce922edf'], 'phone' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_STRING_MAX_20_84e891bd'], \App\Support\Constants::ENUM_EMAIL => \App\Support\Constants::VALIDATION_RULES['NULLABLE_EMAIL_MAX_255_883521c1'], 'max_purchase_price' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_NUMERIC_MIN_0_cd2f5084'], 'preferred_property_types' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_ARRAY_e31aef79'], 'preferred_states' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_ARRAY_e31aef79'], 'preferred_zip_codes' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_ARRAY_e31aef79'], \App\Support\Constants::ENUM_NOTES => \App\Support\Constants::VALIDATION_RULES['NULLABLE_STRING_c3ac9b46']];
        if (!$isRE) {
            $rules['asset_classes'] = \App\Support\Constants::VALIDATION_RULES['NULLABLE_ARRAY_e31aef79'];
        }
        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            return response()->json(['error' => 'Validation failed.', 'details' => $validator->errors()], 422);
        }
        $data = $validator->validated();
        $data['tenant_id'] = $tenant->id;
        // Duplicate check by email
        if (!empty($data[\App\Support\Constants::ENUM_EMAIL])) {
            $existing = Buyer::withoutGlobalScopes()->where('tenant_id', $tenant->id)->where(\App\Support\Constants::ENUM_EMAIL, $data[\App\Support\Constants::ENUM_EMAIL])->first();
            if ($existing) {
                return response()->json(['success' => true, 'duplicate' => true, 'message' => __(':label with this email already exists.', [\App\Support\Constants::ENUM_LABEL => $terms['buyer_singular']]), 'buyer_id' => $existing->id]);
            }
        }
        $buyer = Buyer::withoutGlobalScopes()->create($data);
        AuditLog::log('buyer.created_via_api', $buyer);
        return response()->json(['success' => true, 'buyer_id' => $buyer->id], 201);
    }
    public function update(Request $request, int $id)
    {
        $tenant = $request->attributes->get('tenant');
        $isRE = BusinessModeService::isRealEstate($tenant);
        $buyer = Buyer::withoutGlobalScopes()->where('tenant_id', $tenant->id)->findOrFail($id);
        $rules = ['first_name' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_STRING_MAX_255_ce922edf'], 'last_name' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_STRING_MAX_255_ce922edf'], 'company' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_STRING_MAX_255_ce922edf'], 'phone' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_STRING_MAX_20_84e891bd'], \App\Support\Constants::ENUM_EMAIL => \App\Support\Constants::VALIDATION_RULES['NULLABLE_EMAIL_MAX_255_883521c1'], 'max_purchase_price' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_NUMERIC_MIN_0_cd2f5084'], 'preferred_property_types' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_ARRAY_e31aef79'], 'preferred_states' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_ARRAY_e31aef79'], 'preferred_zip_codes' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_ARRAY_e31aef79'], \App\Support\Constants::ENUM_NOTES => \App\Support\Constants::VALIDATION_RULES['NULLABLE_STRING_c3ac9b46']];
        if (!$isRE) {
            $rules['asset_classes'] = \App\Support\Constants::VALIDATION_RULES['NULLABLE_ARRAY_e31aef79'];
        }
        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            return response()->json(['error' => 'Validation failed.', 'details' => $validator->errors()], 422);
        }
        $buyer->update($validator->validated());
        return response()->json(['success' => true, \App\Support\Constants::ENUM_BUYER => $buyer->fresh()]);
    }
}
