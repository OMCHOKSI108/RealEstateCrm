<?php

namespace Tests\Feature\Concerns\WorkspaceOnboardingTest;

trait Test_company_name_is_required_and_invalid_logo_is_rejectedOperation
{
    public function test_company_name_is_required_and_invalid_logo_is_rejected(): void
    {
        $admin = $this->createTenantWithAdmin([], ['onboarding_completed' => false]);
        $this->actingAs($admin)->put('/onboarding/company', ['timezone' => 'Invalid/Timezone', 'currency' => 'INVALID', 'logo' => \Illuminate\Http\UploadedFile::fake()->create('file.pdf', 20, 'application/pdf')])->assertSessionHasErrors(['company_name', 'timezone', 'currency', 'logo']);
    }
}
