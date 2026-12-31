<?php

namespace App\Http\Requests;

use App\Services\CustomFieldService;
use Illuminate\Foundation\Http\FormRequest;
class ActivityRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }
    public function rules(): array
    {
        $activityTypes = implode(',', CustomFieldService::getValidSlugs('activity_type'));
        return [\App\Support\Constants::ENUM_TYPE => "required|in:{$activityTypes},stage_change", 'subject' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_STRING_MAX_255_ce922edf'], 'body' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_STRING_c3ac9b46']];
    }
}
