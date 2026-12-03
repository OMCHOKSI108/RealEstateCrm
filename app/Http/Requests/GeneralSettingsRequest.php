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
        return [
            'name' => 'nullable|string|max:255',
            'theme_color' => ['nullable', 'regex:/^#[0-9a-fA-F]{6}$/D'],
            'timezone' => 'nullable|string|max:100',
            'currency' => 'nullable|string|max:3',
            'date_format' => 'nullable|string|max:20',
            'country' => 'nullable|string|max:2',
            'measurement_system' => 'nullable|in:imperial,metric',
            'locale' => 'nullable|string|max:10',
            'logo' => 'nullable|image|mimes:png|max:2048',
        ];
    }
}
