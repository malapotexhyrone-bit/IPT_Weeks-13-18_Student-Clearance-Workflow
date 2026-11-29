# Activity 1 — Ordinary-Use and Peak-Use Workload Models

The controlled workload represents normal clearance processing and a short enrollment or graduation peak. It exercises liveness, readiness, student clearance status, office task queues, and the administrator failure queue with fictional records only. Tests ran on one Windows computer against `https://localhost:8443/api/v1` and an isolated SQLite database because the existing XAMPP MariaDB data directory could not start safely.

| Profile | Users | Requests | Mix | Thresholds |
| --- | ---: | ---: | --- | --- |
| Ordinary | 4 | 100 | 10% live, 10% ready, 40% student, 30% office, 10% admin | p95 ≤ 750 ms; errors ≤ 1%; ≥ 5 req/s |
| Peak | 16 | 400 | 5% live, 10% ready, 45% student, 30% office, 10% admin | p95 ≤ 1,200 ms; errors ≤ 2%; ≥ 10 req/s |

| Measure | Ordinary | Peak |
| --- | ---: | ---: |
| Success | 100/100 | 400/400 |
| p50 | 290.72 ms | 419.36 ms |
| p95 | 347.79 ms | 550.07 ms |
| p99 | 437.18 ms | 590.67 ms |
| Throughput | 9.61 req/s | 31.25 req/s |
| Error rate | 0% | 0% |

## One-page interpretation

Both profiles passed their declared local thresholds. Peak throughput was about 3.25 times the ordinary result while p95 latency increased by about 202 ms. This supports only a bounded conclusion: the build handled the modeled short academic peak on this computer and dataset without errors.

This is not a production capacity claim. It excludes real network delay, multiple servers, a production database, endurance, and a large university dataset. The Apache worker working set grew from approximately 48.3 MB to 397.7 MB across the observations, so memory behavior needs investigation before broader readiness. The appropriate recommendation is conditional readiness for controlled academic demonstration only.
