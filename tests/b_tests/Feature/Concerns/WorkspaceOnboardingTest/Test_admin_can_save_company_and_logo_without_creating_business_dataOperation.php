<?php

namespace Tests\Feature\Concerns\WorkspaceOnboardingTest;

trait Test_admin_can_save_company_and_logo_without_creating_business_dataOperation
{
    public function test_admin_can_save_company_and_logo_without_creating_business_data(): void
    {
        \Illuminate\Support\Facades\Storage::fake('public');
        $admin = $this->createTenantWithAdmin([], ['onboarding_completed' => false]);
        $this->actingAs($admin)->put('/onboarding/company', [
            'company_name' => 'Acme Realty',
            'timezone' => 'Asia/Kolkata',
            'currency' => 'INR',
            // Upload an actual PNG fixture without requiring GD to manufacture it.
            'logo' => \Illuminate\Http\UploadedFile::fake()->createWithContent('company.png', file_get_contents(dirname(__DIR__, 2) . '/../Fixtures/company.png')),
        ])->assertRedirect(route('onboarding.index', ['step' => 2]));
        $tenant = $admin->tenant->fresh();
        $this->assertSame('Acme Realty', $tenant->branding_name);
        $this->assertSame('Acme Realty', $tenant->name);
        \Illuminate\Support\Facades\Storage::disk('public')->assertExists($tenant->logo_path);
        $this->assertDatabaseCount('leads', 0);
        $this->assertDatabaseCount('deals', 0);
        $this->assertDatabaseCount('buyers', 0);
    }
}
