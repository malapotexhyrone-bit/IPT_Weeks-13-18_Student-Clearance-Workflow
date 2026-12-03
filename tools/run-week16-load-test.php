<?php

declare(strict_types=1);

use App\Models\User;
use Illuminate\Contracts\Console\Kernel;
use Illuminate\Support\Str;

require __DIR__.'/../backend/vendor/autoload.php';

$app = require_once __DIR__.'/../backend/bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();

$options = getopt('', ['profile:', 'base-url::', 'output::']);
$profileName = $options['profile'] ?? null;
$baseUrl = rtrim($options['base-url'] ?? 'https://localhost:8443/api/v1', '/');
$profilesPath = __DIR__.'/week16-workload-profiles.json';

if (! is_string($profileName) || ! in_array($profileName, ['ordinary', 'peak'], true)) {
    fwrite(STDERR, "Use --profile=ordinary or --profile=peak.\n");
    exit(1);
}

$profiles = json_decode((string) file_get_contents($profilesPath), true, flags: JSON_THROW_ON_ERROR);
$profile = $profiles[$profileName];
$defaultOutput = __DIR__."/../weeks/week-16/evidence/test-results/W16-".strtoupper($profileName)."-RESULTS.json";
$outputPath = $options['output'] ?? $defaultOutput;

if (! is_string($outputPath) || trim($outputPath) === '') {
    fwrite(STDERR, "The output path must not be empty.\n");
    exit(1);
}

$users = [
    'student' => User::query()->where('email', 'student.demo@example.test')->firstOrFail(),
    'office' => User::query()->where('email', 'library.reviewer@example.test')->firstOrFail(),
    'admin' => User::query()->where('email', 'clearance.admin@example.test')->firstOrFail(),
];

$tokens = [];

try {
    foreach ($users as $role => $user) {
        $user->tokens()->where('name', 'week16-load-test')->delete();
        $tokens[$role] = $user->createToken(
            'week16-load-test',
            ['workflow'],
            now()->addMinutes(30),
        )->plainTextToken;
    }

    $result = runLoad($profileName, $profile, $baseUrl, $tokens);
    $directory = dirname($outputPath);

    if (! is_dir($directory) && ! mkdir($directory, 0775, true) && ! is_dir($directory)) {
        throw new RuntimeException("Could not create output directory: {$directory}");
    }

    file_put_contents(
        $outputPath,
        json_encode($result, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR).PHP_EOL,
    );

    printf(
        "%s: %d requests, %.2f req/s, p95 %.2f ms, %.2f%% errors, thresholds %s\n",
        $profileName,
        $result['summary']['requests'],
        $result['summary']['throughput_requests_per_second'],
        $result['summary']['latency_ms']['p95'],
        $result['summary']['error_rate_percent'],
        $result['acceptance']['passed'] ? 'PASSED' : 'FAILED',
    );
    printf("Saved sanitized results to %s\n", realpath($outputPath) ?: $outputPath);

    exit($result['acceptance']['passed'] ? 0 : 2);
} finally {
    foreach ($users as $user) {
        $user->tokens()->where('name', 'week16-load-test')->delete();
    }
}

function runLoad(string $profileName, array $profile, string $baseUrl, array $tokens): array
{
    $requestPool = buildRequestPool($profile['request_mix']);
    $latencies = [];
    $statusCounts = [];
    $endpointResults = [];
    $errors = [];
    $completed = 0;
    $requestIndex = 0;
    $startedAtIso = now()->toIso8601String();
    $startedAt = hrtime(true);
    $resourceBefore = getrusage();

    while ($completed < $profile['total_requests']) {
        $batchSize = min($profile['concurrency'], $profile['total_requests'] - $completed);
        $multiHandle = curl_multi_init();
        $handles = [];

        for ($position = 0; $position < $batchSize; $position++) {
            $request = $requestPool[$requestIndex % count($requestPool)];
            $requestIndex++;
            $url = $baseUrl.$request['path'];
            $headers = [
                'Accept: application/json',
                'X-Correlation-ID: '.strtoupper((string) Str::ulid()),
            ];

            if (isset($request['role'])) {
                $headers[] = 'Authorization: Bearer '.$tokens[$request['role']];
            }

            $handle = curl_init($url);
            $curlOptions = [
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_HTTPHEADER => $headers,
                CURLOPT_CONNECTTIMEOUT_MS => $profile['connect_timeout_ms'],
                CURLOPT_TIMEOUT_MS => $profile['request_timeout_ms'],
                CURLOPT_SSL_VERIFYPEER => true,
                CURLOPT_SSL_VERIFYHOST => 2,
            ];
            $caCertificate = config('secure_exchange.ca_certificate');

            if (is_string($caCertificate) && is_file($caCertificate)) {
                $curlOptions[CURLOPT_CAINFO] = $caCertificate;
            }

            curl_setopt_array($handle, $curlOptions);
            curl_multi_add_handle($multiHandle, $handle);
            $handles[] = ['handle' => $handle, 'request' => $request, 'url' => $url];
        }

        do {
            $multiStatus = curl_multi_exec($multiHandle, $active);

            if ($active > 0) {
                curl_multi_select($multiHandle, 1.0);
            }
        } while ($active > 0 && $multiStatus === CURLM_OK);

        foreach ($handles as $item) {
            $handle = $item['handle'];
            $request = $item['request'];
            $body = (string) curl_multi_getcontent($handle);
            $status = (int) curl_getinfo($handle, CURLINFO_RESPONSE_CODE);
            $latencyMs = round((float) curl_getinfo($handle, CURLINFO_TOTAL_TIME) * 1000, 2);
            $curlError = curl_error($handle);
            if ($status === 0 && $curlError === '') {
                $curlError = 'No HTTP response was received before the bounded connection timeout.';
            }
            $passed = $curlError === '' && $status === $request['expected_status'];
            $endpoint = $request['name'];

            $latencies[] = $latencyMs;
            $statusCounts[(string) $status] = ($statusCounts[(string) $status] ?? 0) + 1;
            $endpointResults[$endpoint] ??= [
                'requests' => 0,
                'successes' => 0,
                'errors' => 0,
                'latencies_ms' => [],
            ];
            $endpointResults[$endpoint]['requests']++;
            $endpointResults[$endpoint]['latencies_ms'][] = $latencyMs;

            if ($passed) {
                $endpointResults[$endpoint]['successes']++;
            } else {
                $endpointResults[$endpoint]['errors']++;

                if (count($errors) < 20) {
                    $decoded = json_decode($body, true);
                    $errors[] = [
                        'endpoint' => $endpoint,
                        'status' => $status,
                        'transport_error' => $curlError === '' ? null : $curlError,
                        'safe_error_code' => is_array($decoded) ? ($decoded['error']['code'] ?? null) : null,
                    ];
                }
            }

            curl_multi_remove_handle($multiHandle, $handle);
            curl_close($handle);
        }

        curl_multi_close($multiHandle);
        $completed += $batchSize;

        if ($profile['think_time_ms'] > 0 && $completed < $profile['total_requests']) {
            usleep($profile['think_time_ms'] * 1000);
        }
    }

    $durationSeconds = max((hrtime(true) - $startedAt) / 1_000_000_000, 0.001);
    $resourceAfter = getrusage();
    $errorsCount = array_sum(array_column($endpointResults, 'errors'));
    sort($latencies);

    foreach ($endpointResults as &$endpointResult) {
        $endpointLatencies = $endpointResult['latencies_ms'];
        sort($endpointLatencies);
        unset($endpointResult['latencies_ms']);
        $endpointResult['latency_ms'] = summarizeLatencies($endpointLatencies);
    }
    unset($endpointResult);

    $summary = [
        'requests' => $completed,
        'successes' => $completed - $errorsCount,
        'errors' => $errorsCount,
        'error_rate_percent' => round(($errorsCount / $completed) * 100, 2),
        'duration_seconds' => round($durationSeconds, 3),
        'throughput_requests_per_second' => round($completed / $durationSeconds, 2),
        'latency_ms' => summarizeLatencies($latencies),
        'http_status_counts' => (object) $statusCounts,
    ];
    $thresholds = $profile['acceptance_thresholds'];
    $checks = [
        'p95_latency_ms' => $summary['latency_ms']['p95'] <= $thresholds['p95_latency_ms'],
        'error_rate_percent' => $summary['error_rate_percent'] <= $thresholds['max_error_rate_percent'],
        'minimum_throughput' => $summary['throughput_requests_per_second'] >= $thresholds['min_throughput_requests_per_second'],
    ];

    return [
        'schema_version' => 1,
        'profile' => $profileName,
        'started_at' => $startedAtIso,
        'completed_at' => now()->toIso8601String(),
        'environment' => [
            'base_url' => $baseUrl,
            'php_version' => PHP_VERSION,
            'operating_system' => PHP_OS_FAMILY,
            'database_driver' => config('database.default'),
            'data_classification' => 'fictional controlled data',
        ],
        'workload' => [
            'simulated_users' => $profile['concurrency'],
            'total_requests' => $profile['total_requests'],
            'think_time_ms_between_batches' => $profile['think_time_ms'],
            'connect_timeout_ms' => $profile['connect_timeout_ms'],
            'request_timeout_ms' => $profile['request_timeout_ms'],
            'request_mix_percent' => array_column($profile['request_mix'], 'weight', 'name'),
        ],
        'summary' => $summary,
        'endpoints' => $endpointResults,
        'resource_observations' => [
            'client_peak_memory_mb' => round(memory_get_peak_usage(true) / 1024 / 1024, 2),
            'client_user_cpu_seconds' => round(resourceSeconds($resourceAfter, 'ru_utime') - resourceSeconds($resourceBefore, 'ru_utime'), 4),
            'client_system_cpu_seconds' => round(resourceSeconds($resourceAfter, 'ru_stime') - resourceSeconds($resourceBefore, 'ru_stime'), 4),
            'scope_note' => 'Client-process signals only; server and database process observations are recorded separately.',
        ],
        'acceptance' => [
            'thresholds' => $thresholds,
            'checks' => $checks,
            'passed' => ! in_array(false, $checks, true),
        ],
        'sample_errors' => $errors,
        'limitations' => [
            'Controlled localhost test on one development computer.',
            'Fixed request count is not an endurance or enterprise-capacity test.',
            'Short-lived test tokens are created in memory and revoked after the run.',
        ],
    ];
}

function buildRequestPool(array $requestMix): array
{
    $pool = [];

    foreach ($requestMix as $request) {
        for ($copy = 0; $copy < $request['weight']; $copy++) {
            $pool[] = $request;
        }
    }

    mt_srand(1600);
    shuffle($pool);

    return $pool;
}

function summarizeLatencies(array $latencies): array
{
    if ($latencies === []) {
        return ['minimum' => 0, 'average' => 0, 'p50' => 0, 'p95' => 0, 'p99' => 0, 'maximum' => 0];
    }

    return [
        'minimum' => round(min($latencies), 2),
        'average' => round(array_sum($latencies) / count($latencies), 2),
        'p50' => percentile($latencies, 50),
        'p95' => percentile($latencies, 95),
        'p99' => percentile($latencies, 99),
        'maximum' => round(max($latencies), 2),
    ];
}

function percentile(array $sortedValues, int $percentile): float
{
    $index = (int) ceil(($percentile / 100) * count($sortedValues)) - 1;

    return round((float) $sortedValues[max(0, $index)], 2);
}

function resourceSeconds(array $usage, string $prefix): float
{
    return ($usage[$prefix.'.tv_sec'] ?? 0) + (($usage[$prefix.'.tv_usec'] ?? 0) / 1_000_000);
}
