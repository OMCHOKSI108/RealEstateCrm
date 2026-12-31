<?php

namespace Tests\Feature\Concerns\AdminClientClusterMapTest;

trait Test_invalid_parameters_return_validation_errorsOperation
{
    /**
     * 7. Invalid bounding boxes, zoom values, and date ranges are rejected.
     */
    public function test_invalid_parameters_return_validation_errors(): void
    {
        $this->actingAsAdmin();
        // Malformed bbox
        $this->getJson('/api/v1/admin/analytics/client-map/clusters?bbox=not-a-box')->assertStatus(422)->assertJsonValidationErrors(['bbox']);
        // Inverted latitude (south > north)
        $this->getJson('/api/v1/admin/analytics/client-map/clusters?bbox=-100,50,-90,40')->assertStatus(422)->assertJsonValidationErrors(['bbox']);
        // Out of range latitude
        $this->getJson('/api/v1/admin/analytics/client-map/clusters?bbox=-100,-100,-90,40')->assertStatus(422)->assertJsonValidationErrors(['bbox']);
        // Invalid zoom
        $this->getJson('/api/v1/admin/analytics/client-map/clusters?zoom=30')->assertStatus(422)->assertJsonValidationErrors(['zoom']);
        $this->getJson('/api/v1/admin/analytics/client-map/clusters?zoom=-2')->assertStatus(422)->assertJsonValidationErrors(['zoom']);
        // Inverted date range (from > to)
        $this->getJson('/api/v1/admin/analytics/client-map/clusters?from=2026-10-20&to=2026-10-10')->assertStatus(422)->assertJsonValidationErrors(['to']);
        // Invalid limit
        $this->getJson('/api/v1/admin/analytics/client-map/clusters?limit=5000')->assertStatus(422)->assertJsonValidationErrors(['limit']);
    }
}
