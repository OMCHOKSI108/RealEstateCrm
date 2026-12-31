<?php

namespace App\Http\Controllers\Concerns\ListController;

trait MapRowToFields
{
    /**
     * Map a CSV row to field names using the column mapping.
     */
    private function mapRowToFields(array $row, array $mapping, array $header): array
    {
        $data = [];
        foreach ($mapping as $index => $field) {
            if (isset($row[$index])) {
                $data[$field] = trim($row[$index]);
            }
        }
        return $data;
    }
}
