<?php

namespace App\Services\Ai\Concerns\AiInsightService;

trait SuggestCsvMapping
{
    public function suggestCsvMapping(array $headers, array $sampleRows): array
    {
        $headerList = implode(', ', array_map(fn($header, $index) => "[{$index}] \"{$header}\"", $headers, array_keys($headers)));
        $sampleText = '';
        foreach (array_slice($sampleRows, 0, 3) as $row) {
            $sampleText .= implode(' | ', $row) . "\n";
        }
        $system = "You are a data mapping expert. Given CSV headers and sample data, map each column to a CRM field. Available CRM fields: first_name, last_name, phone, email, address, city, state, zip_code, notes. Return ONLY a JSON object where keys are column indices (0-based) and values are CRM field names or null if no match. Example: {\"0\": \"first_name\", \"1\": null, \"2\": \"phone\"}";
        $response = $this->provider->chat($system, "CSV Headers: {$headerList}\n\nSample data:\n{$sampleText}\n\nReturn the mapping JSON:", ['temperature' => 0.1]);
        $cleaned = preg_replace('/```(?:json|JSON)?\s*\n?/i', '', $response);
        $cleaned = trim($cleaned);
        $parsed = json_decode($cleaned, true);
        if (!is_array($parsed)) {
            $start = strpos($cleaned, '{');
            $end = strrpos($cleaned, '}');
            if ($start !== false && $end !== false && $end > $start) {
                $parsed = json_decode(substr($cleaned, $start, $end - $start + 1), true);
            }
        }
        if (is_array($parsed)) {
            $validFields = ['first_name', 'last_name', 'phone', \App\Support\Constants::ENUM_EMAIL, 'address', 'city', 'state', 'zip_code', \App\Support\Constants::ENUM_NOTES];
            $result = [];
            foreach ($parsed as $index => $field) {
                if ($field !== null && in_array($field, $validFields, true)) {
                    $result[(int) $index] = $field;
                }
            }
            return $result;
        }
        return [];
    }
}
