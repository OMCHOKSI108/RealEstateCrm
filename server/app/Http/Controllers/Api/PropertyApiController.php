<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Property;
use App\Services\AddressNormalizationService;
use App\Services\CustomFieldService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
class PropertyApiController extends Controller
{
    public function index(Request $request)
    {
        $tenant = $request->attributes->get('tenant');
        $query = Property::withoutGlobalScopes()->where('tenant_id', $tenant->id)->with(\App\Support\Constants::ENUM_LEAD);
        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('address', 'like', "%{$s}%")->orWhere('city', 'like', "%{$s}%")->orWhere('zip_code', 'like', "%{$s}%");
            });
        }
        if ($request->filled('property_type')) {
            $query->where('property_type', $request->property_type);
        }
        if ($request->filled('state')) {
            $query->where('state', strtoupper($request->state));
        }
        if ($request->filled('zip_code')) {
            $query->where('zip_code', $request->zip_code);
        }
        if ($request->filled('since')) {
            $query->where('created_at', '>=', $request->since);
        }
        return response()->json($query->latest()->paginate($request->integer('per_page', 25)));
    }
    public function show(Request $request, int $id)
    {
        $tenant = $request->attributes->get('tenant');
        $property = Property::withoutGlobalScopes()->where('tenant_id', $tenant->id)->with(\App\Support\Constants::ENUM_LEAD)->findOrFail($id);
        return response()->json($property);
    }
    public function store(Request $request)
    {
        $tenant = $request->attributes->get('tenant');
        $validator = Validator::make($request->all(), ['lead_id' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_INTEGER_7cdf1990'], 'address' => \App\Support\Constants::VALIDATION_RULES['REQUIRED_STRING_MAX_255_ba32e1bf'], 'city' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_STRING_MAX_100_6e98003c'], 'state' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_STRING_MAX_2_4c4a4dc8'], 'zip_code' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_STRING_MAX_10_75c85ea3'], 'property_type' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_STRING_MAX_100_6e98003c'], 'bedrooms' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_INTEGER_MIN_0_415b0c2b'], 'bathrooms' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_NUMERIC_MIN_0_cd2f5084'], 'square_footage' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_INTEGER_MIN_0_415b0c2b'], 'year_built' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_INTEGER_MIN_1800_MAX_2100_f7b26ef5'], 'lot_size' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_STRING_MAX_50_64d39b69'], 'estimated_value' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_NUMERIC_MIN_0_cd2f5084'], 'repair_estimate' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_NUMERIC_MIN_0_cd2f5084'], \App\Support\Constants::ENUM_AFTER_REPAIR_VALUE => \App\Support\Constants::VALIDATION_RULES['NULLABLE_NUMERIC_MIN_0_cd2f5084'], 'asking_price' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_NUMERIC_MIN_0_cd2f5084'], \App\Support\Constants::ENUM_OUR_OFFER => \App\Support\Constants::VALIDATION_RULES['NULLABLE_NUMERIC_MIN_0_cd2f5084'], \App\Support\Constants::ENUM_CONDITION => \App\Support\Constants::VALIDATION_RULES['NULLABLE_STRING_MAX_100_6e98003c'], 'distress_markers' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_ARRAY_e31aef79'], \App\Support\Constants::ENUM_NOTES => \App\Support\Constants::VALIDATION_RULES['NULLABLE_STRING_c3ac9b46'], 'listing_status' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_STRING_MAX_50_64d39b69'], 'listed_at' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_DATE_089bf9a6'], 'sold_at' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_DATE_089bf9a6'], 'sold_price' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_NUMERIC_MIN_0_cd2f5084'], 'mls_number' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_STRING_MAX_50_64d39b69']]);
        if ($validator->fails()) {
            return response()->json(['error' => 'Validation failed.', 'details' => $validator->errors()], 422);
        }
        $data = $validator->validated();
        $data['tenant_id'] = $tenant->id;
        $data = AddressNormalizationService::normalizeAll($data);
        // Validate lead_id belongs to tenant
        if (!empty($data['lead_id'])) {
            \App\Models\Lead::withoutGlobalScopes()->where('tenant_id', $tenant->id)->findOrFail($data['lead_id']);
        }
        // Compute MAO if applicable (wholesale mode only)
        if (!\App\Services\BusinessModeService::isRealEstate($tenant) && !empty($data[\App\Support\Constants::ENUM_AFTER_REPAIR_VALUE]) && !empty($data['repair_estimate'])) {
            $data['maximum_allowable_offer'] = $data[\App\Support\Constants::ENUM_AFTER_REPAIR_VALUE] * 0.7 - $data['repair_estimate'];
        }
        $property = Property::withoutGlobalScopes()->create($data);
        AuditLog::log('property.created_via_api', $property);
        return response()->json(['success' => true, 'property_id' => $property->id], 201);
    }
    public function update(Request $request, int $id)
    {
        $tenant = $request->attributes->get('tenant');
        $property = Property::withoutGlobalScopes()->where('tenant_id', $tenant->id)->findOrFail($id);
        $validator = Validator::make($request->all(), ['address' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_STRING_MAX_255_ce922edf'], 'city' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_STRING_MAX_100_6e98003c'], 'state' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_STRING_MAX_2_4c4a4dc8'], 'zip_code' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_STRING_MAX_10_75c85ea3'], 'property_type' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_STRING_MAX_100_6e98003c'], 'bedrooms' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_INTEGER_MIN_0_415b0c2b'], 'bathrooms' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_NUMERIC_MIN_0_cd2f5084'], 'square_footage' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_INTEGER_MIN_0_415b0c2b'], 'year_built' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_INTEGER_MIN_1800_MAX_2100_f7b26ef5'], 'lot_size' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_STRING_MAX_50_64d39b69'], 'estimated_value' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_NUMERIC_MIN_0_cd2f5084'], 'repair_estimate' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_NUMERIC_MIN_0_cd2f5084'], \App\Support\Constants::ENUM_AFTER_REPAIR_VALUE => \App\Support\Constants::VALIDATION_RULES['NULLABLE_NUMERIC_MIN_0_cd2f5084'], 'asking_price' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_NUMERIC_MIN_0_cd2f5084'], \App\Support\Constants::ENUM_OUR_OFFER => \App\Support\Constants::VALIDATION_RULES['NULLABLE_NUMERIC_MIN_0_cd2f5084'], \App\Support\Constants::ENUM_CONDITION => \App\Support\Constants::VALIDATION_RULES['NULLABLE_STRING_MAX_100_6e98003c'], 'distress_markers' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_ARRAY_e31aef79'], \App\Support\Constants::ENUM_NOTES => \App\Support\Constants::VALIDATION_RULES['NULLABLE_STRING_c3ac9b46'], 'listing_status' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_STRING_MAX_50_64d39b69'], 'listed_at' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_DATE_089bf9a6'], 'sold_at' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_DATE_089bf9a6'], 'sold_price' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_NUMERIC_MIN_0_cd2f5084'], 'mls_number' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_STRING_MAX_50_64d39b69']]);
        if ($validator->fails()) {
            return response()->json(['error' => 'Validation failed.', 'details' => $validator->errors()], 422);
        }
        $data = $validator->validated();
        $data = AddressNormalizationService::normalizeAll($data);
        if (!\App\Services\BusinessModeService::isRealEstate($tenant) && !empty($data[\App\Support\Constants::ENUM_AFTER_REPAIR_VALUE]) && !empty($data['repair_estimate'])) {
            $data['maximum_allowable_offer'] = $data[\App\Support\Constants::ENUM_AFTER_REPAIR_VALUE] * 0.7 - $data['repair_estimate'];
        }
        $property->update($data);
        return response()->json(['success' => true, \App\Support\Constants::ENUM_PROPERTY => $property->fresh()]);
    }
}
