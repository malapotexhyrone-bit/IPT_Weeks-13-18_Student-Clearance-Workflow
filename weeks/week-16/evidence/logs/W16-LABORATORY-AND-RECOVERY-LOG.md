# Week 16 Laboratory and Recovery Log

**Date:** 29 November 2026 (Asia/Manila) — fictional data only

| Phase | Actual result | Evidence |
| --- | --- | --- |
| MariaDB start | XAMPP MySQL stopped unexpectedly; no destructive repair attempted. | documented limitation |
| Isolation | Ignored SQLite database migrated/seeded; API ready. | Week 16 configuration |
| Health | 3 tests passed, 20 assertions. | test source/JUnit |
| Ordinary | 100 successes; p95 347.79 ms; 9.61 req/s. | `W16-ORDINARY-RESULTS.json` |
| Peak | 400 successes; p95 550.07 ms; 31.25 req/s. | `W16-PEAK-RESULTS.json` |
| Failure | 100 bounded transport failures; p95 512.83 ms. | `W16-BACKEND-UNAVAILABLE-RESULT.json` |
| Recovery | 100 successes; p95 361.43 ms; 9.53 req/s. | `W16-RECOVERY-RESULTS.json` |
| Browser | Authenticated dashboard, narrow layout, unavailable state, and retry recovery verified. | application screenshot/visual check |
| Resources | Apache worker grew ~48.3 MB to ~397.7 MB. | report observation |
| Audit | Five advisories fixed; final audit clean. | `composer.lock`/final checks |
| Regression | Backend 56/274; Flutter 14; supporting checks passed. | test results |

The recovery proves controlled restart only, not MariaDB restore, code rollback, multi-node failover, or a production recovery objective.
