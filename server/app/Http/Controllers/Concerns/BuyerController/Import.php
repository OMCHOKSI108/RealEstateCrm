<?php

namespace App\Http\Controllers\Concerns\BuyerController;

trait Import
{
    /**
     * Import buyers from a CSV file.
     */
    public function import(\Illuminate\Http\Request $request)
    {
        $this->authorize('import', \App\Models\Buyer::class);
        $request->validate(['file' => \App\Support\Constants::VALIDATION_RULES['REQUIRED_FILE_MIMES_CSV_TXT_MAX_5120_65ee7e48']]);
        $file = $request->file('file');
        $handle = fopen($file->getRealPath(), 'r');
        if ($handle === false) {
            return redirect()->route('buyers.index')->with('error', 'Unable to read the CSV file.');
        }
        // Read header row
        $header = fgetcsv($handle);
        if ($header === false) {
            fclose($handle);
            return redirect()->route('buyers.index')->with('error', 'The CSV file is empty or invalid.');
        }
        // Normalize headers (lowercase, trim)
        $header = array_map(function ($col) {
            return strtolower(trim($col));
        }, $header);
        // Map expected columns
        $columnMap = ['first_name' => null, 'last_name' => null, 'company' => null, 'phone' => null, \App\Support\Constants::ENUM_EMAIL => null, 'max_purchase_price' => null];
        foreach ($header as $index => $col) {
            if (array_key_exists($col, $columnMap)) {
                $columnMap[$col] = $index;
            }
        }
        // first_name and last_name are required columns
        if ($columnMap['first_name'] === null || $columnMap['last_name'] === null) {
            fclose($handle);
            return redirect()->route('buyers.index')->with('error', 'CSV must contain at least first_name and last_name columns.');
        }
        $tenantId = auth()->user()->tenant_id;
        $imported = 0;
        while (($row = fgetcsv($handle)) !== false) {
            // Skip empty rows
            if (count($row) === 0 || count($row) === 1 && trim($row[0]) === '') {
                continue;
            }
            $firstName = trim($row[$columnMap['first_name']] ?? '');
            $lastName = trim($row[$columnMap['last_name']] ?? '');
            // Skip rows without required name fields
            if ($firstName === '' || $lastName === '') {
                continue;
            }
            \App\Models\Buyer::create(['tenant_id' => $tenantId, 'first_name' => $firstName, 'last_name' => $lastName, 'company' => $columnMap['company'] !== null ? trim($row[$columnMap['company']] ?? '') : null, 'phone' => $columnMap['phone'] !== null ? trim($row[$columnMap['phone']] ?? '') : null, \App\Support\Constants::ENUM_EMAIL => $columnMap[\App\Support\Constants::ENUM_EMAIL] !== null ? trim($row[$columnMap[\App\Support\Constants::ENUM_EMAIL]] ?? '') : null, 'max_purchase_price' => $columnMap['max_purchase_price'] !== null && isset($row[$columnMap['max_purchase_price']]) && is_numeric(trim($row[$columnMap['max_purchase_price']])) ? (float) trim($row[$columnMap['max_purchase_price']]) : null]);
            $imported++;
        }
        fclose($handle);
        $term = \App\Services\BusinessModeService::isRealEstate() ? 'clients' : \App\Support\Constants::ENUM_BUYERS;
        return redirect()->route('buyers.index')->with('success', "Successfully imported {$imported} {$term}.");
    }
}
