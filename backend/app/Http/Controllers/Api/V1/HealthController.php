<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Services\DatabaseHealthProbe;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Throwable;

class HealthController extends Controller
{
    public function live(Request $request): JsonResponse
    {
        return response()->json([
            'data' => [
                'status' => 'live',
                'application' => 'student-clearance-workflow',
            ],
            'meta' => [
                'correlation_id' => $request->attributes->get('correlation_id'),
                'checked_at' => now()->toIso8601String(),
            ],
        ]);
    }

    public function ready(Request $request, DatabaseHealthProbe $databaseProbe): JsonResponse
    {
        try {
            $databaseMilliseconds = $databaseProbe->check();

            return response()->json([
                'data' => [
                    'status' => 'ready',
                    'dependencies' => [
                        'database' => [
                            'status' => 'reachable',
                            'response_time_ms' => $databaseMilliseconds,
                        ],
                    ],
                ],
                'meta' => [
                    'correlation_id' => $request->attributes->get('correlation_id'),
                    'checked_at' => now()->toIso8601String(),
                ],
            ]);
        } catch (Throwable $exception) {
            $correlationId = $request->attributes->get('correlation_id');

            Log::warning('Readiness check failed because the database is unavailable.', [
                'correlation_id' => $correlationId,
                'dependency' => 'database',
                'exception_class' => $exception::class,
            ]);

            return response()->json([
                'error' => [
                    'code' => 'DEPENDENCY_UNAVAILABLE',
                    'message' => 'The application is not ready to receive workflow requests.',
                    'correlation_id' => $correlationId,
                    'fields' => (object) [],
                ],
                'data' => [
                    'status' => 'not_ready',
                    'dependencies' => [
                        'database' => ['status' => 'unavailable'],
                    ],
                ],
            ], 503);
        }
    }
}
