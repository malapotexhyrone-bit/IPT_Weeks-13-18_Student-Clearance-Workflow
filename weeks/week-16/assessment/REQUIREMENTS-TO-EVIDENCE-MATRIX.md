# Week 16 Requirements to Evidence Matrix

**Build under evaluation:** published baseline `bffec145787ddad76afb387810cc0a1d0a04b19c`; compliance addendum remains local until student review.

**Environment:** Windows, PHP 8.2.12, Laravel 12.73.0, Apache 2.4.58, Flutter 3.47.8, Dart 3.13.7, controlled SQLite, fictional data.

| Requirement or case | Preconditions and expected result | Actual result | Outcome and evidence |
| --- | --- | --- | --- |
| Ordinary workload | API ready; 4 users; p95 ≤ 750 ms, errors ≤ 1%, throughput ≥ 5 req/s | 100/100; p95 347.79 ms; 0% errors; 9.61 req/s | Pass — `W16-ORDINARY-RESULTS.json` |
| Peak workload | API ready; 16 users; p95 ≤ 1,200 ms, errors ≤ 2%, throughput ≥ 10 req/s | 400/400; p95 550.07 ms; 0% errors; 31.25 req/s | Pass — `W16-PEAK-RESULTS.json` |
| Invalid input | Required or malformed fields are rejected without partial records | Validation tests pass with the correlated error contract | Pass — backend XML and Flutter JSON |
| Unauthenticated | Protected endpoint without a token returns safe HTTP 401 | Authentication and initiation tests pass | Pass — backend XML |
| Forbidden role/action | Wrong role or office receives safe HTTP 403 | Ownership and role-boundary tests pass | Pass — backend XML and Flutter JSON |
| Not found | Missing resource hides internals and returns correlation | Hardening and Flutter not-found tests pass | Pass — regression results |
| Duplicate | Reused initiation or idempotency key creates no duplicate | Duplicate/idempotency tests pass | Pass — backend XML |
| Dependency failure | Database probe fails safely with HTTP 503 and correlation | Focused readiness test passes | Pass — health test and backend XML |
| API unavailable | Unused HTTPS port; bounded failure; no mutation | 100 bounded failures; p95 512.83 ms | Expected failure accepted — unavailable JSON |
| Recovery | Same API restarted; readiness and ordinary thresholds return | 100/100; p95 361.43 ms; 9.53 req/s | Pass — recovery JSON |
| Responsive client | Principal states readable at desktop and narrow widths | Desktop login, narrow login, and narrow dashboard inspected | Pass within captured states — application screenshots |

The adverse checks come from the same continuing project and support Week 16 reliability interpretation. They do not convert the short SQLite run into a production-readiness claim.
