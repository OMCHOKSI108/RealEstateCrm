<?php

namespace App\Http\Requests;

use App\Models\CustomFieldDefinition;
use App\Services\CustomFieldService;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
class LeadRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }
    public function rules(): array
    {
        $leadSources = implode(',', CustomFieldService::getValidSlugs('lead_source'));
        $leadStatuses = implode(',', CustomFieldService::getValidSlugs('lead_status'));
        $rules = ['agent_id' => [\App\Support\Constants::VALIDATION_RULES['REQUIRED_1a77d416'], Rule::exists('users', 'id')->where('tenant_id', auth()->user()->tenant_id)], 'first_name' => \App\Support\Constants::VALIDATION_RULES['REQUIRED_STRING_MAX_255_ba32e1bf'], 'last_name' => \App\Support\Constants::VALIDATION_RULES['REQUIRED_STRING_MAX_255_ba32e1bf'], 'phone' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_STRING_MAX_20_84e891bd'], \App\Support\Constants::ENUM_EMAIL => \App\Support\Constants::VALIDATION_RULES['NULLABLE_EMAIL_MAX_255_883521c1'], 'lead_source' => "required|in:{$leadSources}", \App\Support\Constants::ENUM_STATUS => "required|in:{$leadStatuses}", 'temperature' => \App\Support\Constants::VALIDATION_RULES['REQUIRED_IN_HOT_WARM_COLD_bb9fb31c'], 'timezone' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_STRING_MAX_50_64d39b69'], \App\Support\Constants::ENUM_DO_NOT_CONTACT => \App\Support\Constants::VALIDATION_RULES['NULLABLE_BOOLEAN_b2af22e6'], 'contact_type' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_STRING_IN_SELLER_LEAD_BUYER_LEAD_ACTIVE_CLIENT_PAST_CLIE_48daa562'], \App\Support\Constants::ENUM_NOTES => \App\Support\Constants::VALIDATION_RULES['NULLABLE_STRING_c3ac9b46'], 'custom_fields' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_ARRAY_e31aef79'], 'custom_fields.*' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_b2bc7b4d']];
        // Add validation for required custom fields
        $definitions = CustomFieldDefinition::forEntity(\App\Support\Constants::ENUM_LEAD);
        foreach ($definitions as $field) {
            if ($field->required) {
                $rules["custom_fields.{$field->slug}"] = \App\Support\Constants::VALIDATION_RULES['REQUIRED_1a77d416'];
            }
            if ($field->field_type === \App\Support\Constants::ENUM_NUMBER) {
                $rules["custom_fields.{$field->slug}"] = ($field->required ? \App\Support\Constants::VALIDATION_RULES['REQUIRED_1a77d416'] : \App\Support\Constants::VALIDATION_RULES['NULLABLE_b2bc7b4d']) . '|numeric';
            }
            if ($field->field_type === \App\Support\Constants::ENUM_DATE) {
                $rules["custom_fields.{$field->slug}"] = ($field->required ? \App\Support\Constants::VALIDATION_RULES['REQUIRED_1a77d416'] : \App\Support\Constants::VALIDATION_RULES['NULLABLE_b2bc7b4d']) . '|date';
            }
        }
        return $rules;
    }
    public function messages(): array
    {
        return \App\Support\Constants::DATA_MAPS['APP_HTTP_REQUESTS_LEADREQUEST_MESSAGES'];
    }
}
