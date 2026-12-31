<?php

namespace App\Jobs\Concerns\ProcessCsvImport;

trait Handle
{
    public function handle(): void
    {
        $importLog = \App\Models\ImportLog::withoutGlobalScopes()->find($this->importLogId);
        if (!$importLog) {
            return;
        }
        $importLog->update([\App\Support\Constants::ENUM_STATUS => \App\Support\Constants::ENUM_PROCESSING]);
        try {
            $handle = fopen($this->filePath, 'r');
            if (!$handle) {
                $importLog->update([\App\Support\Constants::ENUM_STATUS => \App\Support\Constants::ENUM_FAILED, 'error_message' => 'Unable to read CSV file.']);
                return;
            }
            $header = fgetcsv($handle);
            $mapping = $this->columnMapping ?? $this->autoMapColumns($header);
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
                    $existingLead = \App\Models\Lead::withoutGlobalScopes()->where('tenant_id', $this->tenantId)->where('phone', $phone)->first();
                }
                if (!$existingLead && $address) {
                    $existingLead = \App\Models\Lead::withoutGlobalScopes()->where('tenant_id', $this->tenantId)->whereHas(\App\Support\Constants::ENUM_PROPERTY, function ($q) use ($address) {
                        $q->whereRaw('LOWER(TRIM(address)) = ?', [$address]);
                    })->first();
                }
                $zipCode = $rowData['zip_code'] ?? null;
                $detectedTimezone = \App\Services\ZipTimezoneService::detect($zipCode);
                if ($existingLead) {
                    if ($this->dedupeStrategy === \App\Support\Constants::ENUM_UPDATE) {
                        // Update existing lead with new data
                        $updateData = array_filter($rowData, fn($v) => $v !== null && $v !== '');
                        unset($updateData['tenant_id']);
                        // don't update tenant
                        $existingLead->update($updateData);
                        $updatedRows++;
                    }
                    // Always add to list regardless of strategy
                    if (!$existingLead->lists()->where('list_id', $this->listId)->exists()) {
                        $existingLead->lists()->attach($this->listId);
                    }
                    if ($detectedTimezone && !$existingLead->timezone) {
                        $existingLead->update(['timezone' => $detectedTimezone]);
                    }
                    $duplicates++;
                    $affectedLeadIds[] = $existingLead->id;
                    if ($this->dedupeStrategy !== \App\Support\Constants::ENUM_CREATE_NEW) {
                        continue;
                        // skip creating new lead
                    }
                } else {
                    $newLead = \App\Models\Lead::create(['tenant_id' => $this->tenantId, 'agent_id' => null, 'lead_source' => \App\Support\Constants::ENUM_LIST_IMPORT, 'first_name' => $rowData['first_name'] ?? '', 'last_name' => $rowData['last_name'] ?? '', 'phone' => $phone, \App\Support\Constants::ENUM_EMAIL => $rowData[\App\Support\Constants::ENUM_EMAIL] ?? null, \App\Support\Constants::ENUM_STATUS => \App\Support\Constants::ENUM_NEW, 'timezone' => $detectedTimezone]);
                    $newLead->lists()->attach($this->listId);
                    $imported++;
                    $affectedLeadIds[] = $newLead->id;
                }
                // Update progress every 50 rows
                if (($imported + $skipped + $duplicates) % 50 === 0) {
                    $importLog->update(['imported_rows' => $imported, 'skipped_rows' => $skipped, 'duplicate_rows' => $duplicates, 'total_rows' => $imported + $skipped + $duplicates]);
                }
            }
            fclose($handle);
            // Update list record count
            \App\Models\LeadList::withoutGlobalScopes()->where('id', $this->listId)->update(['record_count' => $imported + $duplicates]);
            // Final update
            $importLog->update([\App\Support\Constants::ENUM_STATUS => \App\Support\Constants::ENUM_COMPLETED, 'total_rows' => $imported + $skipped + $duplicates, 'imported_rows' => $imported, 'skipped_rows' => $skipped, 'duplicate_rows' => $duplicates, 'updated_rows' => $updatedRows]);
            // Recalculate motivation scores
            $motivationService = new \App\Services\MotivationScoreService();
            $affectedLeads = \App\Models\Lead::withoutGlobalScopes()->whereIn('id', array_unique($affectedLeadIds))->get();
            foreach ($affectedLeads as $lead) {
                $motivationService->recalculate($lead);
            }
            // AI Lead Qualification (limit to first 50 new leads to control API costs)
            try {
                $tenant = \App\Models\Tenant::find($this->tenantId);
                if ($tenant && $tenant->ai_enabled) {
                    $listType = \App\Models\LeadList::withoutGlobalScopes()->where('id', $this->listId)->value(\App\Support\Constants::ENUM_TYPE);
                    $aiService = new \App\Services\AiService($tenant);
                    $newLeads = $affectedLeads->where(\App\Support\Constants::ENUM_STATUS, \App\Support\Constants::ENUM_NEW)->take(\App\Support\Constants::QUERY_LIMITS['TAKE_50']);
                    foreach ($newLeads as $lead) {
                        try {
                            $qualification = $aiService->qualifyLead($lead, $listType);
                            if (!empty($qualification['temperature'])) {
                                $lead->update(['temperature' => $qualification['temperature']]);
                            }
                        } catch (\Exception $e) {
                            break;
                            // Stop on first failure (likely rate limit or key issue)
                        }
                    }
                }
            } catch (\Exception $e) {
                \Illuminate\Support\Facades\Log::warning('AI qualification during CSV import failed: ' . $e->getMessage());
            }
            // Clean up temp file
            if (file_exists($this->filePath)) {
                @unlink($this->filePath);
            }
        } catch (\Exception $e) {
            $importLog->update([\App\Support\Constants::ENUM_STATUS => \App\Support\Constants::ENUM_FAILED, 'error_message' => $e->getMessage()]);
            \Illuminate\Support\Facades\Log::error('CSV Import failed: ' . $e->getMessage(), ['import_log_id' => $this->importLogId]);
        }
    }
}
