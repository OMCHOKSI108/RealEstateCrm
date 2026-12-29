<?php

namespace Tests\Feature;

use App\Models\Lead;
use App\Models\Sequence;
use App\Models\SequenceEnrollment;
use App\Models\Tenant;
use App\Models\Workflow;
use App\Models\WorkflowStep;
use App\Services\WorkflowEngine;
use Tests\TestCase;

class WorkflowAndSequenceTest extends TestCase
{
    private function actingAsOnboardedAdmin(array $tenantOverrides = []): void
    {
        $this->actingAsAdmin($tenantOverrides);
        $this->adminUser->update(['onboarding_completed' => true]);
    }

    public function test_admin_can_create_toggle_and_delete_workflow(): void
    {
        $this->actingAsOnboardedAdmin();

        $this->get('/workflows')->assertStatus(200);
        $this->get('/workflows/create')->assertStatus(200);

        $storeResponse = $this->post('/workflows', [
            'name' => 'New Lead Follow-up',
            'description' => 'Creates a follow-up task when a lead is created',
            'trigger_type' => 'lead.created',
        ]);

        $workflow = Workflow::where('name', 'New Lead Follow-up')->firstOrFail();
        $storeResponse->assertRedirect(route('workflows.edit', $workflow));
        $this->assertFalse($workflow->is_active);

        // Toggle active
        $this->postJson("/workflows/{$workflow->id}/toggle")
            ->assertStatus(200)
            ->assertJson(['success' => true, 'is_active' => true]);

        $this->assertTrue($workflow->fresh()->is_active);

        // Add action step
        $stepResponse = $this->postJson("/workflows/{$workflow->id}/steps", [
            'type' => 'action',
            'action_type' => 'create_task',
            'delay_minutes' => 1,
            'config' => [
                'title' => 'Call new lead',
                'due_days' => 1,
            ],
        ]);

        $stepResponse->assertStatus(200)
            ->assertJson(['success' => true]);

        $this->assertDatabaseHas('workflow_steps', [
            'workflow_id' => $workflow->id,
            'type' => 'action',
            'action_type' => 'create_task',
        ]);

        // Delete workflow
        $this->delete("/workflows/{$workflow->id}")
            ->assertRedirect(route('workflows.index'));

        $this->assertDatabaseMissing('workflows', ['id' => $workflow->id]);
    }

    public function test_workflow_engine_executes_active_workflow_on_trigger(): void
    {
        $this->actingAsOnboardedAdmin();

        $workflow = Workflow::create([
            'tenant_id' => $this->tenant->id,
            'name' => 'Auto Task Workflow',
            'trigger_type' => 'lead.created',
            'trigger_config' => [],
            'is_active' => true,
            'run_count' => 0,
        ]);

        WorkflowStep::create([
            'workflow_id' => $workflow->id,
            'position' => 1,
            'type' => 'action',
            'action_type' => 'create_task',
            'delay_minutes' => 1,
            'config' => [
                'title' => 'Automated Welcome Call',
                'due_days' => 1,
            ],
        ]);

        $lead = $this->createLead();

        app(WorkflowEngine::class)->trigger('lead.created', $lead);

        $this->assertEquals(1, $workflow->fresh()->run_count);
        $this->assertDatabaseHas('workflow_run_logs', [
            'workflow_id' => $workflow->id,
        ]);
        $this->assertDatabaseHas('tasks', [
            'tenant_id' => $this->tenant->id,
            'lead_id' => $lead->id,
            'title' => 'Automated Welcome Call',
        ]);
    }

    public function test_admin_can_crud_sequence_and_enroll_unenroll_lead(): void
    {
        $this->actingAsOnboardedAdmin();
        $lead = $this->createLead();

        $this->get('/sequences')->assertStatus(200);
        $this->get('/sequences/create')->assertStatus(200);

        $storeResponse = $this->post('/sequences', [
            'name' => '7-Day Motivated Seller Drip',
            'is_active' => true,
            'steps' => [
                [
                    'order' => 1,
                    'delay_days' => 0,
                    'action_type' => 'email',
                    'message_template' => 'Hi {{first_name}}, checking in!',
                ],
                [
                    'order' => 2,
                    'delay_days' => 3,
                    'action_type' => 'task',
                    'message_template' => 'Follow up call',
                ],
            ],
        ]);

        $sequence = Sequence::where('name', '7-Day Motivated Seller Drip')->firstOrFail();
        $storeResponse->assertRedirect(route('sequences.show', $sequence));
        $this->assertCount(2, $sequence->steps);

        // Enroll lead
        $this->post("/sequences/{$sequence->id}/enroll", ['lead_id' => $lead->id])
            ->assertRedirect();

        $this->assertDatabaseHas('sequence_enrollments', [
            'sequence_id' => $sequence->id,
            'lead_id' => $lead->id,
            'status' => 'active',
        ]);

        // Duplicate enrollment should be prevented
        $this->post("/sequences/{$sequence->id}/enroll", ['lead_id' => $lead->id])
            ->assertRedirect()
            ->assertSessionHas('error');

        $this->assertEquals(1, SequenceEnrollment::where('sequence_id', $sequence->id)->where('lead_id', $lead->id)->count());

        // Unenroll lead
        $this->delete("/sequences/{$sequence->id}/unenroll/{$lead->id}")
            ->assertRedirect();

        $this->assertDatabaseMissing('sequence_enrollments', [
            'sequence_id' => $sequence->id,
            'lead_id' => $lead->id,
        ]);

        // Delete sequence
        $this->delete("/sequences/{$sequence->id}")
            ->assertRedirect(route('sequences.index'));

        $this->assertDatabaseMissing('sequences', ['id' => $sequence->id]);
    }

    public function test_workflow_tenant_isolation(): void
    {
        $otherTenant = Tenant::create([
            'name' => 'Other Tenant',
            'slug' => 'other-tenant-wf',
            'email' => 'wf@other.test',
            'status' => 'active',
        ]);
        $otherWorkflow = Workflow::create([
            'tenant_id' => $otherTenant->id,
            'name' => 'Other Tenant Workflow',
            'trigger_type' => 'lead.created',
            'is_active' => true,
        ]);

        $this->actingAsOnboardedAdmin();

        $this->get("/workflows/{$otherWorkflow->id}/edit")->assertStatus(404);
    }
}
