<?php

namespace App\Jobs\Concerns\ProcessCsvImport;

trait AutoMapColumns
{
    private function autoMapColumns(array $header): array
    {
        $mapping = [];
        $fieldMap = ['first_name' => ['first_name', 'first name', 'firstname'], 'last_name' => ['last_name', 'last name', 'lastname'], 'phone' => ['phone', 'phone_number', 'phone number', 'tel'], \App\Support\Constants::ENUM_EMAIL => [\App\Support\Constants::ENUM_EMAIL, 'email_address', 'email address'], 'address' => ['address', 'property_address', 'property address', 'street'], 'zip_code' => ['zip_code', 'zip', 'zipcode', 'postal_code', 'postal code']];
        foreach ($header as $index => $col) {
            $normalized = strtolower(trim($col));
            foreach ($fieldMap as $field => $aliases) {
                if (in_array($normalized, $aliases)) {
                    $mapping[$index] = $field;
                    break;
                }
            }
        }
        return $mapping;
    }
}
