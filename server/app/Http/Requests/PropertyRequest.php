<?php

namespace App\Http\Requests;

use App\Services\BusinessModeService;
use App\Services\CustomFieldService;
use Illuminate\Foundation\Http\FormRequest;
class PropertyRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }
    public function rules(): array
    {
        $propertyTypes = implode(',', CustomFieldService::getValidSlugs('property_type'));
        $conditions = implode(',', CustomFieldService::getValidSlugs('property_condition'));
        $distressMarkers = implode(',', CustomFieldService::getValidSlugs('distress_markers'));
        $rules = ['address' => \App\Support\Constants::VALIDATION_RULES['REQUIRED_STRING_MAX_255_ba32e1bf'], 'city' => \App\Support\Constants::VALIDATION_RULES['REQUIRED_STRING_MAX_255_ba32e1bf'], 'state' => \App\Support\Constants::VALIDATION_RULES['REQUIRED_STRING_MAX_2_a9a569e1'], 'zip_code' => \App\Support\Constants::VALIDATION_RULES['REQUIRED_STRING_MAX_10_e6271680'], 'property_type' => "required|in:{$propertyTypes}", 'bedrooms' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_INTEGER_MIN_0_415b0c2b'], 'bathrooms' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_INTEGER_MIN_0_415b0c2b'], 'square_footage' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_INTEGER_MIN_0_415b0c2b'], 'year_built' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_INTEGER_MIN_1800_MAX__17a1ebae'] . date('Y'), 'lot_size' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_NUMERIC_MIN_0_cd2f5084'], 'estimated_value' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_NUMERIC_MIN_0_cd2f5084'], 'asking_price' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_NUMERIC_MIN_0_cd2f5084'], \App\Support\Constants::ENUM_CONDITION => "nullable|in:{$conditions}", \App\Support\Constants::ENUM_NOTES => \App\Support\Constants::VALIDATION_RULES['NULLABLE_STRING_c3ac9b46']];
        if (BusinessModeService::isRealEstate()) {
            $rules += [\App\Support\Constants::ENUM_LIST_PRICE => \App\Support\Constants::VALIDATION_RULES['NULLABLE_NUMERIC_MIN_0_cd2f5084'], 'listing_status' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_IN_ACTIVE_PENDING_SOLD_WITHDRAWN_EXPIRED_f0691d4f'], 'listed_at' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_DATE_089bf9a6'], 'sold_at' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_DATE_089bf9a6'], 'sold_price' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_NUMERIC_MIN_0_cd2f5084'], 'mls_number' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_STRING_MAX_50_64d39b69']];
        } else {
            $rules += ['repair_estimate' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_NUMERIC_MIN_0_cd2f5084'], \App\Support\Constants::ENUM_AFTER_REPAIR_VALUE => \App\Support\Constants::VALIDATION_RULES['NULLABLE_NUMERIC_MIN_0_GTE_REPAIR_ESTIMATE_d872b7cb'], \App\Support\Constants::ENUM_OUR_OFFER => \App\Support\Constants::VALIDATION_RULES['NULLABLE_NUMERIC_MIN_0_cd2f5084'], 'distress_markers' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_ARRAY_e31aef79'], 'distress_markers.*' => "in:{$distressMarkers}"];
        }
        return $rules;
    }
    public function messages(): array
    {
        return \App\Support\Constants::DATA_MAPS['APP_HTTP_REQUESTS_PROPERTYREQUEST_MESSAGES'];
    }
}
