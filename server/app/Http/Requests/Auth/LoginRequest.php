<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;
class LoginRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }
    /**
     * Get the validation rules for the login form.
     */
    public function rules(): array
    {
        return \App\Support\Constants::DATA_MAPS['APP_HTTP_REQUESTS_AUTH_LOGINREQUEST_RULES'];
    }
    public function messages(): array
    {
        return \App\Support\Constants::DATA_MAPS['APP_HTTP_REQUESTS_AUTH_LOGINREQUEST_MESSAGES'];
    }
}
