<?php

namespace Tests\Feature;

use App\Services\DatabaseHealthProbe;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Mockery;
use RuntimeException;
use Tests\TestCase;

class HealthCheckTest extends TestCase
{
    public function test_liveness_reports_the_application_process_without_dependency_details(): void
    {
        $response = $this->getJson('/api/v1/health/live');

        $response
            ->assertOk()
            ->assertJsonPath('data.status', 'live')
            ->assertJsonPath('data.application', 'student-clearance-workflow')
            ->assertJsonMissingPath('data.dependencies')
            ->assertHeader('Cache-Control', 'no-store, private');

        $this->assertNotEmpty($response->json('meta.correlation_id'));
        $this->assertNotEmpty($response->json('meta.checked_at'));
    }

    public function test_readiness_reports_a_reachable_database(): void
    {
        $response = $this->getJson('/api/v1/health/ready');

        $response
            ->assertOk()
            ->assertJsonPath('data.status', 'ready')
            ->assertJsonPath('data.dependencies.database.status', 'reachable');

        $this->assertIsNumeric($response->json('data.dependencies.database.response_time_ms'));
    }

    public function test_readiness_fails_safely_and_logs_an_actionable_signal(): void
    {
        $correlationId = (string) Str::ulid();
        Log::shouldReceive('warning')
            ->once()
            ->withArgs(fn (string $message, array $context): bool => $message === 'Readiness check failed because the database is unavailable.'
                && $context['correlation_id'] === $correlationId
                && $context['dependency'] === 'database'
            );
        $databaseProbe = Mockery::mock(DatabaseHealthProbe::class);
        $databaseProbe->shouldReceive('check')
            ->once()
            ->andThrow(new RuntimeException('database details that must not reach the client'));
        $this->app->instance(DatabaseHealthProbe::class, $databaseProbe);

        $response = $this->withHeader('X-Correlation-ID', $correlationId)
            ->getJson('/api/v1/health/ready');

        $response
            ->assertServiceUnavailable()
            ->assertJsonPath('error.code', 'DEPENDENCY_UNAVAILABLE')
            ->assertJsonPath('error.correlation_id', $correlationId)
            ->assertJsonPath('data.status', 'not_ready')
            ->assertJsonPath('data.dependencies.database.status', 'unavailable');

        $this->assertStringNotContainsString('database details', $response->getContent());
    }
}
