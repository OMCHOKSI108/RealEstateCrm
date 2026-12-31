<?php

namespace App\Services\Concerns\ClientClusterService;

trait GetClusters
{
    /**
     * Get clusters and summary for a given tenant and query filters.
     *
     * @param int $tenantId
     * @param array $filters
     * @return array
     */
    public function getClusters(int $tenantId, array $filters = []): array
    {
        $zoom = isset($filters['zoom']) ? (int) $filters['zoom'] : 3;
        $zoom = max(0, min(22, $zoom));
        $limit = isset($filters['limit']) ? (int) $filters['limit'] : 500;
        $limit = max(1, min(2000, $limit));
        $bbox = $filters['bbox'] ?? null;
        $from = $filters['from'] ?? null;
        $to = $filters['to'] ?? null;
        $assignedUserId = $filters['assignedUserId'] ?? null;
        $status = $filters[\App\Support\Constants::ENUM_STATUS] ?? null;
        // Base query for matching clients within tenant
        $baseQuery = \App\Models\Lead::withoutGlobalScopes()->where('tenant_id', $tenantId)->whereNull('deleted_at');
        $filtersApplied = [];
        if (!empty($from)) {
            $baseQuery->where('created_at', '>=', \Carbon\Carbon::parse($from)->startOfDay());
            $filtersApplied['from'] = $from;
        }
        if (!empty($to)) {
            $baseQuery->where('created_at', '<=', \Carbon\Carbon::parse($to)->endOfDay());
            $filtersApplied['to'] = $to;
        }
        if (!empty($assignedUserId)) {
            $baseQuery->where('agent_id', (int) $assignedUserId);
            $filtersApplied['assignedUserId'] = (int) $assignedUserId;
        }
        if (!empty($status)) {
            $baseQuery->where(\App\Support\Constants::ENUM_STATUS, $status);
            $filtersApplied[\App\Support\Constants::ENUM_STATUS] = $status;
        }
        // Summary counts (tenant-scoped and filter-scoped)
        $totalMatchingClients = (clone $baseQuery)->count();
        $clientsWithCoordinates = (clone $baseQuery)->whereNotNull('latitude')->whereNotNull('longitude')->count();
        $clientsWithoutCoordinates = $totalMatchingClients - $clientsWithCoordinates;
        if ($bbox) {
            $filtersApplied['bbox'] = $bbox;
        }
        // If no clients with coordinates, return early with valid empty response
        if ($clientsWithCoordinates === 0) {
            return ['data' => ['clusters' => [], 'summary' => ['totalMatchingClients' => $totalMatchingClients, 'clientsWithCoordinates' => 0, 'clientsWithoutCoordinates' => $clientsWithoutCoordinates, 'returnedClusterCount' => 0], 'meta' => ['zoom' => $zoom, 'filtersApplied' => $filtersApplied, 'hasMore' => false]]];
        }
        // Build cluster query
        $clusterQuery = (clone $baseQuery)->whereNotNull('latitude')->whereNotNull('longitude');
        // Apply viewport bounding box if provided
        if ($bbox) {
            $west = (float) $bbox['west'];
            $south = (float) $bbox['south'];
            $east = (float) $bbox['east'];
            $north = (float) $bbox['north'];
            $clusterQuery->whereBetween('latitude', [$south, $north]);
            if ($west <= $east) {
                // Standard bounding box
                $clusterQuery->whereBetween('longitude', [$west, $east]);
            } else {
                // Antimeridian crossing: longitude >= west OR longitude <= east
                $clusterQuery->where(function ($q) use ($west, $east) {
                    $q->where('longitude', '>=', $west)->orWhere('longitude', '<=', $east);
                });
            }
        }
        $step = $this->gridSteps[$zoom] ?? max(0.0001, 30.0 / 2 ** $zoom);
        $stepStr = number_format($step, 6, '.', '');
        $results = $clusterQuery->selectRaw("\n                FLOOR(latitude / {$stepStr}) * {$stepStr} AS cell_lat,\n                FLOOR(longitude / {$stepStr}) * {$stepStr} AS cell_lng,\n                COUNT(id) AS client_count,\n                AVG(latitude) AS avg_lat,\n                AVG(longitude) AS avg_lng,\n                MIN(id) AS sample_lead_id\n            ")->groupBy('cell_lat', 'cell_lng')->orderByDesc('client_count')->limit($limit + 1)->get();
        $hasMore = $results->count() > $limit;
        if ($hasMore) {
            $results = $results->slice(0, $limit);
        }
        // For high zoom levels with single-client clusters, load client preview data safely
        $singleLeadIds = [];
        if ($zoom >= 13) {
            foreach ($results as $row) {
                if ((int) $row->client_count === 1 && $row->sample_lead_id) {
                    $singleLeadIds[] = (int) $row->sample_lead_id;
                }
            }
        }
        $leadsById = [];
        if (!empty($singleLeadIds)) {
            $leads = \App\Models\Lead::withoutGlobalScopes()->whereIn('id', $singleLeadIds)->where('tenant_id', $tenantId)->get();
            $properties = \App\Models\Property::withoutGlobalScopes()->whereIn('lead_id', $singleLeadIds)->where('tenant_id', $tenantId)->get()->keyBy('lead_id');
            foreach ($leads as $lead) {
                $prop = $properties->get($lead->id);
                $leadsById[$lead->id] = ['id' => $lead->id, 'name' => $lead->full_name, \App\Support\Constants::ENUM_STATUS => $lead->status, 'city' => $prop?->city ?? '', 'state' => $prop?->state ?? ''];
            }
        }
        $clusters = [];
        foreach ($results as $row) {
            $cellLat = (float) $row->cell_lat;
            $cellLng = (float) $row->cell_lng;
            $clientCount = (int) $row->client_count;
            $cluster = ['id' => 'cluster_' . substr(md5("{$zoom}_{$cellLat}_{$cellLng}"), 0, 12), 'latitude' => round((float) $row->avg_lat, 6), 'longitude' => round((float) $row->avg_lng, 6), 'clientCount' => $clientCount, 'bounds' => ['south' => round($cellLat, 6), 'west' => round($cellLng, 6), 'north' => round($cellLat + $step, 6), 'east' => round($cellLng + $step, 6)]];
            if ($zoom >= 13 && $clientCount === 1 && isset($leadsById[$row->sample_lead_id])) {
                $cluster['client'] = $leadsById[$row->sample_lead_id];
            }
            $clusters[] = $cluster;
        }
        return ['data' => ['clusters' => $clusters, 'summary' => ['totalMatchingClients' => $totalMatchingClients, 'clientsWithCoordinates' => $clientsWithCoordinates, 'clientsWithoutCoordinates' => $clientsWithoutCoordinates, 'returnedClusterCount' => count($clusters)], 'meta' => ['zoom' => $zoom, 'filtersApplied' => $filtersApplied, 'hasMore' => $hasMore]]];
    }
}
