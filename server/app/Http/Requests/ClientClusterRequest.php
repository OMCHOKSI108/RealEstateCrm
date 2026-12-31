<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
class ClientClusterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }
    public function rules(): array
    {
        return ['bbox' => [\App\Support\Constants::VALIDATION_RULES['NULLABLE_b2bc7b4d'], 'string', function ($attribute, $value, $fail) {
            $parts = explode(',', $value);
            if (count($parts) !== 4) {
                return $fail('The bbox parameter must consist of 4 comma-separated numbers: west,south,east,north.');
            }
            foreach ($parts as $part) {
                if (!is_numeric(trim($part))) {
                    return $fail('All bbox coordinate values must be numeric.');
                }
            }
            $west = (float) trim($parts[0]);
            $south = (float) trim($parts[1]);
            $east = (float) trim($parts[2]);
            $north = (float) trim($parts[3]);
            if ($west < -180 || $west > 180 || $east < -180 || $east > 180) {
                return $fail('Longitude values in bbox must be between -180 and 180 degrees.');
            }
            if ($south < -90 || $south > 90 || $north < -90 || $north > 90) {
                return $fail('Latitude values in bbox must be between -90 and 90 degrees.');
            }
            if ($south > $north) {
                return $fail('The south latitude cannot be greater than north latitude.');
            }
        }], 'zoom' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_INTEGER_MIN_0_MAX_22_b82eddb8'], 'from' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_DATE_FORMAT_Y_M_D_d2188bf0'], 'to' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_DATE_FORMAT_Y_M_D_AFTER_OR_EQUAL_FROM_04513280'], 'assignedUserId' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_INTEGER_7cdf1990'], \App\Support\Constants::ENUM_STATUS => \App\Support\Constants::VALIDATION_RULES['NULLABLE_STRING_MAX_50_64d39b69'], 'limit' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_INTEGER_MIN_1_MAX_2000_a3f5ed71']];
    }
    /**
     * Parse and return parsed bounding box array or null.
     *
     * @return array{west: float, south: float, east: float, north: float}|null
     */
    public function getParsedBbox(): ?array
    {
        $raw = $this->query('bbox');
        if (!$raw) {
            return null;
        }
        $parts = explode(',', $raw);
        if (count($parts) !== 4) {
            return null;
        }
        return ['west' => (float) trim($parts[0]), 'south' => (float) trim($parts[1]), 'east' => (float) trim($parts[2]), 'north' => (float) trim($parts[3])];
    }
}
