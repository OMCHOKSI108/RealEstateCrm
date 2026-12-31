<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
class GeneralSettingsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }
    public function rules(): array
    {
        return \App\Support\Constants::DATA_MAPS['APP_HTTP_REQUESTS_GENERALSETTINGSREQUEST_RULES'];
    }
}
