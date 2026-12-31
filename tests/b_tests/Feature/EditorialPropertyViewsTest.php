<?php

namespace Tests\Feature;

use App\Models\LeadPhoto;
use Tests\TestCase;

class EditorialPropertyViewsTest extends TestCase
{
    public function test_uploaded_photos_are_visible_in_authenticated_property_views(): void
    {
        $this->actingAsAdmin();
        $property = $this->createProperty();
        $photo = LeadPhoto::create([
            'tenant_id' => $this->tenant->id, 'lead_id' => $property->lead_id,
            'filename' => 'exterior.jpg', 'original_name' => 'exterior.jpg',
            'path' => 'lead-photos/private-exterior.jpg', 'mime_type' => 'image/jpeg', 'size' => 100,
            'caption' => 'Exterior & gardens',
        ]);

        $this->get('/properties')->assertOk()
            ->assertSee($photo->url)->assertSee('Detailed financial view')->assertSee('property-type-filter');
        $this->get(route('properties.show', $property))->assertOk()
            ->assertSee($photo->url)->assertSee('Exterior &amp; gardens', false);
    }

    public function test_public_portal_does_not_publish_private_lead_photos(): void
    {
        $this->createTenantWithAdmin(['buyer_portal_enabled' => true]);
        $property = $this->createProperty();
        $this->createDeal(['lead_id' => $property->lead_id, 'stage' => 'dispositions']);
        LeadPhoto::create([
            'tenant_id' => $this->tenant->id, 'lead_id' => $property->lead_id,
            'filename' => 'private.jpg', 'original_name' => 'private.jpg',
            'path' => 'lead-photos/confidential-interior.jpg', 'mime_type' => 'image/jpeg', 'size' => 100,
        ]);

        $this->get(route('buyer-portal.show', $this->tenant->slug))->assertOk()
            ->assertSee($property->address)->assertSee('filter-city')
            ->assertDontSee('confidential-interior.jpg');
    }
}
