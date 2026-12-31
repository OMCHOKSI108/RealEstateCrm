<?php

namespace App\Http\Requests;

use App\Models\Showing;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
class ShowingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }
    public function rules(): array
    {
        return ['property_id' => [\App\Support\Constants::VALIDATION_RULES['REQUIRED_1a77d416'], Rule::exists(\App\Support\Constants::ENUM_PROPERTIES, 'id')->where('tenant_id', auth()->user()->tenant_id)], 'lead_id' => [\App\Support\Constants::VALIDATION_RULES['NULLABLE_b2bc7b4d'], Rule::exists(\App\Support\Constants::ENUM_LEADS, 'id')->where('tenant_id', auth()->user()->tenant_id)], 'deal_id' => [\App\Support\Constants::VALIDATION_RULES['NULLABLE_b2bc7b4d'], Rule::exists(\App\Support\Constants::ENUM_DEALS, 'id')->where('tenant_id', auth()->user()->tenant_id)], 'agent_id' => [\App\Support\Constants::VALIDATION_RULES['NULLABLE_b2bc7b4d'], Rule::exists('users', 'id')->where('tenant_id', auth()->user()->tenant_id)], 'showing_date' => \App\Support\Constants::VALIDATION_RULES['REQUIRED_DATE_4fb7e51e'], 'showing_time' => \App\Support\Constants::VALIDATION_RULES['REQUIRED_1a77d416'], 'duration_minutes' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_INTEGER_MIN_15_MAX_480_c9c5cef4'], \App\Support\Constants::ENUM_STATUS => [\App\Support\Constants::VALIDATION_RULES['NULLABLE_b2bc7b4d'], Rule::in(array_keys(Showing::STATUSES))], 'feedback' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_STRING_c3ac9b46'], 'outcome' => [\App\Support\Constants::VALIDATION_RULES['NULLABLE_b2bc7b4d'], Rule::in(array_keys(Showing::OUTCOMES))], 'listing_agent_name' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_STRING_MAX_255_ce922edf'], 'listing_agent_phone' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_STRING_MAX_50_64d39b69'], \App\Support\Constants::ENUM_NOTES => \App\Support\Constants::VALIDATION_RULES['NULLABLE_STRING_c3ac9b46']];
    }
}
