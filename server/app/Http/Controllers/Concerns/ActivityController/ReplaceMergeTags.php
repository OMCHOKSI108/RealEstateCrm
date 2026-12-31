<?php

namespace App\Http\Controllers\Concerns\ActivityController;

trait ReplaceMergeTags
{
    /**
     * Replace merge tags in email content.
     */
    private function replaceMergeTags(string $content, \App\Models\Lead $lead, $tenant): string
    {
        $property = $lead->property;
        return str_replace(['{first_name}', '{last_name}', '{full_name}', '{email}', '{phone}', '{address}', '{company_name}'], [$lead->first_name ?? '', $lead->last_name ?? '', $lead->full_name ?? '', $lead->email ?? '', $lead->phone ?? '', $property->address ?? '', $tenant->name ?? ''], $content);
    }
}
