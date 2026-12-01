<?php

namespace Tests\Feature;

use App\Models\AcademicTerm;
use App\Models\Clearance;
use App\Models\Deficiency;
use App\Models\Office;
use App\Models\OfficeTask;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class Week17UatTest extends TestCase
{
    use RefreshDatabase;

    public function test_representative_roles_complete_clearance_with_deficiency_resolution_and_re_review(): void
    {
        $context = $this->context();
        Sanctum::actingAs($context['student']);

        $initiation = $this->withHeader('Idempotency-Key', 'week17-normal-001')
            ->postJson('/api/v1/clearances', ['term_code' => $context['term']->code])
            ->assertCreated()
            ->assertJsonPath('data.status', Clearance::STATUS_IN_PROGRESS)
            ->assertJsonCount(2, 'data.office_tasks');

        $clearanceId = (int) $initiation->json('data.id');
        $libraryTask = OfficeTask::query()
            ->where('clearance_id', $clearanceId)
            ->where('office_id', $context['library']->id)
            ->firstOrFail();

        Sanctum::actingAs($context['libraryReviewer']);
        $reported = $this->postJson("/api/v1/office-tasks/{$libraryTask->id}/deficiencies", [
            'description' => 'Return the fictional borrowed reference book.',
        ])->assertCreated()
            ->assertJsonPath('data.status', Deficiency::STATUS_OPEN);

        $deficiencyId = (int) $reported->json('data.id');
        Sanctum::actingAs($context['student']);
        $this->postJson("/api/v1/deficiencies/{$deficiencyId}/resolution", [
            'resolution_note' => 'The fictional book was returned to the test library desk.',
        ])->assertOk()
            ->assertJsonPath('data.status', Deficiency::STATUS_RESOLVED)
            ->assertJsonPath('data.office_task.status', OfficeTask::STATUS_AWAITING_RE_REVIEW);

        Sanctum::actingAs($context['libraryReviewer']);
        $this->postJson("/api/v1/office-tasks/{$libraryTask->id}/approve")
            ->assertOk()
            ->assertJsonPath('data.clearance_status', Clearance::STATUS_IN_PROGRESS);

        $registrarTask = OfficeTask::query()
            ->where('clearance_id', $clearanceId)
            ->where('office_id', $context['registrar']->id)
            ->firstOrFail();
        Sanctum::actingAs($context['registrarReviewer']);
        $this->postJson("/api/v1/office-tasks/{$registrarTask->id}/approve")
            ->assertOk()
            ->assertJsonPath('data.clearance_status', Clearance::STATUS_COMPLETED);

        Sanctum::actingAs($context['student']);
        $this->getJson('/api/v1/clearances/current')
            ->assertOk()
            ->assertJsonPath('data.status', Clearance::STATUS_COMPLETED)
            ->assertJsonPath('data.office_tasks.0.status', OfficeTask::STATUS_APPROVED)
            ->assertJsonPath('data.office_tasks.1.status', OfficeTask::STATUS_APPROVED);

        Sanctum::actingAs($context['admin']);
        $this->getJson('/api/v1/automation/failures')->assertOk();

        $this->assertDatabaseHas('clearance_events', ['event_type' => 'clearance_initiated']);
        $this->assertDatabaseHas('clearance_events', ['event_type' => 'deficiency_reported']);
        $this->assertDatabaseHas('clearance_events', ['event_type' => 'deficiency_resolved']);
        $this->assertDatabaseHas('clearance_events', ['event_type' => 'clearance_completed']);
    }

    public function test_invalid_term_is_rejected_without_partial_clearance(): void
    {
        $context = $this->context();
        Sanctum::actingAs($context['student']);

        $this->postJson('/api/v1/clearances', ['term_code' => 'INVALID-TERM'])
            ->assertUnprocessable()
            ->assertJsonPath('error.code', 'VALIDATION_FAILED');

        $this->assertDatabaseCount('clearances', 0);
        $this->assertDatabaseCount('office_tasks', 0);
    }

    public function test_unauthenticated_request_is_rejected(): void
    {
        $this->context();

        $this->postJson('/api/v1/clearances', ['term_code' => '2026-2027-1'])
            ->assertUnauthorized()
            ->assertJsonPath('error.code', 'UNAUTHENTICATED');
    }

    public function test_wrong_office_cannot_review_another_offices_task(): void
    {
        $context = $this->contextWithClearance();
        $libraryTask = OfficeTask::query()
            ->where('clearance_id', $context['clearance']->id)
            ->where('office_id', $context['library']->id)
            ->firstOrFail();
        Sanctum::actingAs($context['registrarReviewer']);

        $this->postJson("/api/v1/office-tasks/{$libraryTask->id}/deficiencies", [
            'description' => 'This cross-office action must be rejected.',
        ])->assertForbidden()
            ->assertJsonPath('error.code', 'OFFICE_TASK_FORBIDDEN');

        $this->assertDatabaseCount('deficiencies', 0);
    }

    public function test_another_student_cannot_resolve_the_deficiency(): void
    {
        $context = $this->contextWithClearance();
        $libraryTask = OfficeTask::query()
            ->where('clearance_id', $context['clearance']->id)
            ->where('office_id', $context['library']->id)
            ->firstOrFail();
        Sanctum::actingAs($context['libraryReviewer']);
        $response = $this->postJson("/api/v1/office-tasks/{$libraryTask->id}/deficiencies", [
            'description' => 'Return the fictional borrowed reference book.',
        ])->assertCreated();

        Sanctum::actingAs($context['peerStudent']);
        $this->postJson('/api/v1/deficiencies/'.$response->json('data.id').'/resolution', [
            'resolution_note' => 'Attempted resolution by a different student.',
        ])->assertForbidden()
            ->assertJsonPath('error.code', 'DEFICIENCY_FORBIDDEN');

        $this->assertDatabaseHas('deficiencies', [
            'id' => $response->json('data.id'),
            'status' => Deficiency::STATUS_OPEN,
        ]);
    }

    public function test_unavailable_office_configuration_fails_safely_then_recovers(): void
    {
        $term = AcademicTerm::query()->create([
            'code' => '2026-2027-1',
            'name' => 'First Semester 2026-2027',
            'is_active' => true,
        ]);
        $student = User::factory()->create(['role' => User::ROLE_STUDENT]);
        Sanctum::actingAs($student);

        $this->postJson('/api/v1/clearances', ['term_code' => $term->code])
            ->assertStatus(503)
            ->assertJsonPath('error.code', 'CLEARING_OFFICES_UNAVAILABLE');
        $this->assertDatabaseCount('clearances', 0);

        Office::query()->create([
            'code' => 'REGISTRAR',
            'name' => 'Registrar',
            'sort_order' => 10,
            'is_active' => true,
        ]);

        $this->postJson('/api/v1/clearances', ['term_code' => $term->code])
            ->assertCreated()
            ->assertJsonCount(1, 'data.office_tasks');
        $this->assertDatabaseCount('clearances', 1);
        $this->assertDatabaseCount('office_tasks', 1);
    }

    private function contextWithClearance(): array
    {
        $context = $this->context();
        Sanctum::actingAs($context['student']);
        $response = $this->postJson('/api/v1/clearances', [
            'term_code' => $context['term']->code,
        ])->assertCreated();
        $context['clearance'] = Clearance::query()->findOrFail($response->json('data.id'));

        return $context;
    }

    private function context(): array
    {
        $term = AcademicTerm::query()->create([
            'code' => '2026-2027-1',
            'name' => 'First Semester 2026-2027',
            'is_active' => true,
        ]);
        $registrar = Office::query()->create([
            'code' => 'REGISTRAR',
            'name' => 'Registrar',
            'sort_order' => 10,
            'is_active' => true,
        ]);
        $library = Office::query()->create([
            'code' => 'LIBRARY',
            'name' => 'Library',
            'sort_order' => 20,
            'is_active' => true,
        ]);
        $student = User::factory()->create(['role' => User::ROLE_STUDENT]);
        $peerStudent = User::factory()->create(['role' => User::ROLE_STUDENT]);
        $registrarReviewer = User::factory()->create([
            'role' => User::ROLE_OFFICE,
            'office_id' => $registrar->id,
        ]);
        $libraryReviewer = User::factory()->create([
            'role' => User::ROLE_OFFICE,
            'office_id' => $library->id,
        ]);
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        return compact(
            'term',
            'registrar',
            'library',
            'student',
            'peerStudent',
            'registrarReviewer',
            'libraryReviewer',
            'admin',
        );
    }
}
