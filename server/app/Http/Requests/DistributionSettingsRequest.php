<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
class DistributionSettingsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }
    public function rules(): array
    {
        return \App\Support\Constants::DATA_MAPS['APP_HTTP_REQUESTS_DISTRIBUTIONSETTINGSREQUEST_RULES'];
    }
}
