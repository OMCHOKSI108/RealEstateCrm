<?php

namespace App\Jobs\Concerns\ProcessCsvImport;

trait MapRowToFields
{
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
