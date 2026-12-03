# Week 16 Performance, Reliability, and Deployment Evaluation

**Student:** Malapote, Xhyrone Wayne N.

**Course/Section:** BSIT 3-A

**Project:** Project 8 — Student Clearance Workflow

**Date:** 29 November 2026 (Asia/Manila)

## Scope

This controlled nonproduction evaluation measures ordinary and peak activity, verifies liveness/readiness, exercises safe failure and recovery, reviews configuration, and makes a bounded readiness recommendation. It does not claim production capacity or stakeholder acceptance.

## Environment and separation

Flutter Web was built for `https://localhost:8443/api/v1` and served on port 7357. Apache served Laravel using the trusted localhost certificate and `tools/week16-httpd-ssl.conf`. An ignored disposable SQLite database isolated Week 16 evidence because XAMPP MariaDB stopped unexpectedly and had existing recovery/corruption indicators. No destructive database repair was attempted. Results describe SQLite, not MySQL performance.

## Health and monitoring

- `/health/live` reports application execution without dependency detail.
- `/health/ready` probes the database and returns safe HTTP 503 `DEPENDENCY_UNAVAILABLE` when needed.
- Focused health tests: 3 passed, 20 assertions.
- JSON results, Laravel/Apache logs, and process observations provide local monitoring evidence.
- Centralized alerting and escalation ownership remain unimplemented.

## Measurements

| Result | Ordinary | Peak | Outcome |
| --- | ---: | ---: | --- |
| p50 | 290.72 ms | 419.36 ms | Recorded |
| p95 | 347.79 ms | 550.07 ms | Passed 750/1,200 ms |
| p99 | 437.18 ms | 590.67 ms | Recorded |
| Throughput | 9.61 req/s | 31.25 req/s | Passed 5/10 req/s |
| Errors | 0/100 | 0/400 | Passed 1%/2% limits |

The runner used 24 MB peak memory. Apache's worker working set rose from about 48.3 MB to 397.7 MB, requiring an endurance investigation.

## Failure and recovery

The unused HTTPS port produced 100/100 bounded failures, 100% error rate, and p95 512.83 ms. After restarting the same API configuration, readiness succeeded and the recovery profile passed 100/100 at p95 361.43 ms and 9.53 req/s. This proves restart recovery in scope, not data restore or version rollback.

## Verification

- Backend: 56 tests, 274 assertions.
- Flutter: 14 tests; analysis passed; release build completed.
- Pint, Composer validation, and locked audit passed.
- Five newly published Symfony advisories were corrected with compatible lockfile updates; the final audit was clean and regressions passed.
- Existing and current tests cover success, invalid, unauthenticated, forbidden, not-found, duplicate, dependency, unavailable, and recovery paths.

## Rollback plan

Stop traffic, preserve evidence/data, diagnose liveness versus readiness, then—with administrator approval—deploy immutable `v15.0.0-week15-testing-hardening` in a clean worktree. Restore data only from a verified compatible backup. Recheck health, roles, and the ordinary profile before reopening.

## Recommendation

**Conditional readiness for controlled academic nonproduction demonstration only.** Broader readiness is withheld until MariaDB is repaired and tested, memory growth is investigated, backup/restore and full rollback are exercised, complete HTTPS is established, and alert ownership is defined.

## Final reflection — student approved

Week 16 helped me understand that performance and reliability testing involves more than checking whether an application works. I learned to measure response time, throughput, error rates, resource usage, and system behavior during ordinary and peak workloads. The ordinary workload recorded a p95 response time of 347.79 ms, while the peak workload recorded 550.07 ms. Both met the selected thresholds, but these results only represent the controlled local environment and do not prove production capacity.

I also learned the importance of separating liveness and readiness checks. Liveness confirms that the application is running, while readiness verifies that essential dependencies, such as the database, are available. During the controlled failure test, requests failed within bounded time limits instead of waiting indefinitely. After restarting the API, all 100 recovery requests completed successfully. However, this only verified restart recovery—not database restoration or complete version rollback.

The evaluation also revealed an important limitation: Apache worker memory increased from approximately 48.3 MB to 397.7 MB. This means a longer endurance test is needed to determine whether the increase indicates a memory problem. MariaDB testing, backup restoration, full rollback, complete HTTPS deployment, and monitoring ownership also remain unfinished.

Based on the evidence, I recommend the Student Clearance Workflow only for a controlled academic nonproduction demonstration. Before considering a broader deployment, I would retest the system with MariaDB, investigate memory usage, rehearse backup restoration and rollback, and establish proper monitoring and escalation responsibilities. This activity taught me to make readiness decisions based on measurable evidence and to state limitations honestly instead of claiming that a system is production-ready without sufficient testing.

## Limitations and AI acknowledgment

The test used one computer, short workloads, a small fictional dataset, SQLite, no failover, no backup restore, and no production monitoring. AI assisted implementation, testing, and drafting; the student must verify, personalize, and defend the work.
