<?php

namespace App\Http\Controllers\Concerns\ListController;

trait ProcessImportSync
{
    /**
     * Process import synchronously (fallback when queue driver is sync).
     */
    private function processImportSync(string $filePath, int $tenantId, \App\Models\LeadList $leadList, \App\Models\ImportLog $importLog, ?array $columnMapping, string $dedupeStrategy = \App\Support\Constants::ENUM_SKIP): void
    {
        $importLog->update([\App\Support\Constants::ENUM_STATUS => \App\Support\Constants::ENUM_PROCESSING]);
        $handle = fopen($filePath, 'r');
        if (!$handle) {
            $importLog->update([\App\Support\Constants::ENUM_STATUS => \App\Support\Constants::ENUM_FAILED, 'error_message' => 'Unable to read CSV file.']);
            return;
        }
        $header = fgetcsv($handle);
        $mapping = $columnMapping ?? $this->autoMapColumns($header);
        $imported = 0;
        $skipped = 0;
        $duplicates = 0;
        $updatedRows = 0;
        $affectedLeadIds = [];
        while (($row = fgetcsv($handle)) !== false) {
            if (empty(array_filter($row))) {
                $skipped++;
                continue;
            }
            $rowData = $this->mapRowToFields($row, $mapping, $header);
            $phone = $rowData['phone'] ?? null;
            $address = isset($rowData['address']) ? strtolower(trim($rowData['address'])) : null;
            $existingLead = null;
            if ($phone) {
                $existingLead = \App\Models\Lead::where('tenant_id', $tenantId)->where('phone', $phone)->first();
            }
            if (!$existingLead && $address) {
                $existingLead = \App\Models\Lead::where('tenant_id', $tenantId)->whereHas(\App\Support\Constants::ENUM_PROPERTY, function ($q) use ($address) {
                    $q->whereRaw('LOWER(TRIM(address)) = ?', [$address]);
                })->first();
            }
            $zipCode = $rowData['zip_code'] ?? null;
            $detectedTimezone = \App\Services\ZipTimezoneService::detect($zipCode);
            if ($existingLead) {
                if ($dedupeStrategy === \App\Support\Constants::ENUM_UPDATE) {
                    $updateData = array_filter($rowData, fn($v) => $v !== null && $v !== '');
                    unset($updateData['tenant_id']);
                    $existingLead->update($updateData);
                    $updatedRows++;
                }
                if (!$existingLead->lists()->where('list_id', $leadList->id)->exists()) {
                    $existingLead->lists()->attach($leadList->id);
                }
                if ($detectedTimezone && !$existingLead->timezone) {
                    $existingLead->update(['timezone' => $detectedTimezone]);
                }
                $duplicates++;
                $affectedLeadIds[] = $existingLead->id;
                if ($dedupeStrategy !== \App\Support\Constants::ENUM_CREATE_NEW) {
                    continue;
                }
            }
            // Create new lead (for non-duplicates, or create_new strategy)
            if (!$existingLead || $dedupeStrategy === \App\Support\Constants::ENUM_CREATE_NEW) {
                $newLead = \App\Models\Lead::create(['tenant_id' => $tenantId, 'agent_id' => null, 'lead_source' => \App\Support\Constants::ENUM_LIST_IMPORT, 'first_name' => $rowData['first_name'] ?? '', 'last_name' => $rowData['last_name'] ?? '', 'phone' => $phone, \App\Support\Constants::ENUM_EMAIL => $rowData[\App\Support\Constants::ENUM_EMAIL] ?? null, \App\Support\Constants::ENUM_STATUS => \App\Support\Constants::ENUM_NEW, 'timezone' => $detectedTimezone]);
                $newLead->lists()->attach($leadList->id);
                $imported++;
                $affectedLeadIds[] = $newLead->id;
            }
        }
        fclose($handle);
        $leadList->update(['record_count' => $imported + $duplicates]);
        $importLog->update([\App\Support\Constants::ENUM_STATUS => \App\Support\Constants::ENUM_COMPLETED, 'total_rows' => $imported + $skipped + $duplicates, 'imported_rows' => $imported, 'skipped_rows' => $skipped, 'duplicate_rows' => $duplicates, 'updated_rows' => $updatedRows]);
        // Recalculate motivation scores
        $motivationService = new \App\Services\MotivationScoreService();
        $affectedLeads = \App\Models\Lead::whereIn('id', array_unique($affectedLeadIds))->get();
        foreach ($affectedLeads as $lead) {
            $motivationService->recalculate($lead);
        }
        // Clean up temp file
        if (file_exists($filePath)) {
            @unlink($filePath);
        }
    }
}
