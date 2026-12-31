<?php

namespace App\Http\Controllers\Api\Concerns\LeadIngestController;

trait BuildNotes
{
    /**
     * Build notes string with tracking info.
     */
    private function buildNotes(array $data): ?string
    {
        $parts = [];
        if (!empty($data[\App\Support\Constants::ENUM_NOTES])) {
            $parts[] = $data[\App\Support\Constants::ENUM_NOTES];
        }
        $tracking = [];
        if (!empty($data['utm_source'])) {
            $tracking[] = "utm_source={$data['utm_source']}";
        }
        if (!empty($data['utm_medium'])) {
            $tracking[] = "utm_medium={$data['utm_medium']}";
        }
        if (!empty($data['utm_campaign'])) {
            $tracking[] = "utm_campaign={$data['utm_campaign']}";
        }
        if (!empty($data['external_id'])) {
            $tracking[] = "external_id={$data['external_id']}";
        }
        if ($tracking) {
            $parts[] = '[API Tracking: ' . implode(', ', $tracking) . ']';
        }
        return $parts ? implode("\n", $parts) : null;
    }
}
