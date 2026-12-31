<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;
class RegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }
    /**
     * Get the validation rules for tenant registration.
     */
    public function rules(): array
    {
        return \App\Support\Constants::DATA_MAPS['APP_HTTP_REQUESTS_AUTH_REGISTERREQUEST_RULES'];
    }
    public function messages(): array
    {
        return \App\Support\Constants::DATA_MAPS['APP_HTTP_REQUESTS_AUTH_REGISTERREQUEST_MESSAGES'];
    }
}
